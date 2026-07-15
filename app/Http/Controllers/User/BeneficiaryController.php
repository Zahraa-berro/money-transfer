<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BeneficiaryController extends Controller
{
    //
    public function index()
    {
        $user = Auth::user();

        $beneficiaries = Beneficiary::with('account')
            ->where('user_id', $user->id)
            ->get();

        $users = User::where('id', '!=', $user->id)
            ->where('role', 'user')
            ->where('verified', true)
            ->get();

        return view('user.beneficiaries', compact('beneficiaries', 'users'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'isAccount' => 'required|boolean',
            'payout_method' => 'required|in:cash,wallet,bank',
            'account_phone' => 'nullable|string',
            'full_name' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'currency' => 'nullable|string|max:10',
            'bank_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:255',
        ]);

        $accountUser = null;

        /*
        * If isAccount → beneficiary is an existing system user
        */
        if ($validated['isAccount']) {

            // Find existing user by phone
            $accountUser = User::where('phone', $validated['account_phone'])
                ->where('id', '!=', $user->id)
                ->where('role', 'user')
                ->where('verified', true)
                ->first();

            if (!$accountUser) {
                return response()->json([
                    'success' => false,
                    'message' => 'No user found with this phone number.'
                ], 404);
            }

            // Check if already a beneficiary (even soft deleted)
            $existing = Beneficiary::withTrashed()
                ->where('user_id', $user->id)
                ->where('account_id', $accountUser->id)
                ->first();

            if ($existing) {
                if ($existing->trashed()) {
                    $existing->restore();
                    return response()->json([
                        'success' => true,
                        'message' => 'Beneficiary restored.',
                        'beneficiary' => $existing
                    ]);
                }

                return response()->json([
                    'success' => false,
                    'message' => 'This beneficiary already exists.'
                ], 409);
            }
        }

        /*
        * Prepare data for new beneficiary
        */
        $data = [
            'user_id' => $user->id,

'account_id' => $validated['isAccount']
    ? ($validated['account_id'] ?? null)
    : null,

     
            'full_name' => $validated['isAccount'] ? null : $validated['full_name'],
            'country' => $validated['isAccount'] ? null : $validated['country'],
            'phone' => $validated['isAccount'] ? null : $validated['phone'],
            'currency' => $validated['currency'],
            'bank_name' => $validated['payout_method'] === 'bank' ? $validated['bank_name'] : null,
            'account_number' => $validated['payout_method'] === 'bank' ? $validated['account_number'] : null,
            'isAccount' => $validated['isAccount'],
        ];

        $beneficiary = Beneficiary::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Beneficiary added successfully.',
            'beneficiary' => $beneficiary
        ]);
    }



    public function update(Request $request, $id)
    {
        $beneficiary = Beneficiary::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Only allow edits for cash pickup
        if ($beneficiary->isAccount && empty($beneficiary->bank_name)) {
            return response()->json(['error' => 'Only cash pickup beneficiaries can be edited.'], 403);
        }

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'country' => 'required|string|max:100',
            'phone' => 'required|string|max:30',
            'currency' => 'required|string|max:10',
        ]);

        $beneficiary->update($validated);

        return response()->json(['success' => true]);
    }



    public function destroy($id)
    {
        $beneficiary = Beneficiary::findOrFail($id);
        $beneficiary->delete();

        return response()->json(['success' => true]);
    }
}
