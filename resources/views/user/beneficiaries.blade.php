@extends('layouts.user')

@section('title', 'Beneficiaries')
@section('page-title', 'My Beneficiaries')

@section('page-content')
<div class="beneficiaries-container">

  <div class="beneficiary-form">
    <h2>Add New Beneficiary</h2>

    <form id="beneficiaryForm">
      @csrf
      <div class="form-group">
        <label for="b_method">Preferred Payout Method</label>
        <select id="b_method" name="b_method" required>
          <option value="">Select method</option>
          <option value="cash">Cash Pickup</option>
          <option value="wallet">Mobile Wallet</option>
        </select>
      </div>

      <div class="form-group" id="currencyField">
        <label for="b_currency">Currency</label>
        <select id="b_currency" name="b_currency">
          <option value="">Select currency</option>
          <option value="USD">USD</option>
          <option value="EUR">EUR</option>
          <option value="LBP">LBP</option>
          <option value="GBP">GBP</option>
        </select>
      </div>

      <!-- Bank fields -->
      <div id="bankFields" style="display:none;">
        <div class="form-group">
          <label for="b_bank_name">Bank Name</label>
          <input type="text" id="b_bank_name" name="b_bank_name" placeholder="e.g. Bank of Beirut">
        </div>

        <div class="form-group">
          <label for="b_account_number">Account Number</label>
          <input type="text" id="b_account_number" name="b_account_number" placeholder="e.g. 1234567890">
        </div>
      </div>

      <!-- Fields for non-account beneficiaries -->
      <div id="manualFields">
        <div class="form-group">
          <label for="b_name">Full Name</label>
          <input type="text" id="b_name" name="b_name" placeholder="Receiver full name">
        </div>

        <div class="form-group">
          <label for="b_country">Country</label>
          <select id="b_country" name="b_country">
            <option value="">Select country</option>
            <option value="us">United States</option>
            <option value="fr">France</option>
            <option value="lb">Lebanon</option>
            <option value="uk">United Kingdom</option>
          </select>
        </div>

        <div class="form-group">
          <label for="b_contact">Contact Number</label>
          <input type="text" id="b_contact" name="b_contact" placeholder="e.g. +961 70 123 456">
        </div>
      </div>

      <div class="form-group" id="userSelectGroup" style="display:none;">
          <label for="account_phone">User Phone Number</label>
          <input type="text" id="account_phone" name="account_phone" placeholder="Enter user phone">
      </div>

            <button type="submit">Add Beneficiary</button>
          </form>
        </div>

  <div class="beneficiary-list">
    <div class="list-header">
      <h2>Saved Beneficiaries</h2>
      <input type="text" id="searchBeneficiary" placeholder="Search by name or country...">
    </div>

    <table id="beneficiaryTable">
      <thead>
        <tr>
          <th>Name</th>
          <th>Country</th>
          <th>Method</th>
          <th>Contact</th>
          <th></th>
        </tr>
      </thead>
      <tbody id="beneficiaryBody">
        @foreach($beneficiaries as $b)
        <tr>
          <td>{{ $b->isAccount ? $b->account->name : $b->full_name }}</td>
          <td>{{ $b->country ?? $b->account->country }}</td>
          <td>
              @if($b->isAccount)
                Wallet to Wallet
              @elseif(!empty($b->bank_name))
                Bank
              @else
                Cash Pickup
              @endif
          </td>
          <td>{{ $b->phone ?? $b->account->phone }}</td>
            <td>
            @if(!$b->isAccount && empty($b->bank_name))
            <button class="edit-btn" 
                    data-id="{{ $b->id }}"
                    data-name="{{ $b->full_name }}"
                    data-country="{{ $b->country }}"
                    data-phone="{{ $b->phone }}"
                    data-currency="{{ $b->currency }}">
              Edit
            </button>

          @endif
        <button class="delete-btn" data-id="{{ $b->id }}">Delete</button>
        </td>

        </tr>
        @endforeach
      </tbody>
    </table>
    <div id="editModal" class="modal">
  <div class="modal-content">
    <h3>Edit Beneficiary</h3>
    <form id="editForm">
      @csrf
      @method('PUT')
      <input type="hidden" id="edit_id">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" id="edit_name" required>
      </div>
      <div class="form-group">
        <label>Country</label>
        <input type="text" id="edit_country" required>
      </div>
      <div class="form-group">
        <label>Phone</label>
        <input type="text" id="edit_phone" required>
      </div>
      <div class="form-group">
        <label>Currency</label>
        <select id="edit_currency" required>
          <option value="USD">USD</option>
          <option value="EUR">EUR</option>
          <option value="LBP">LBP</option>
          <option value="GBP">GBP</option>
        </select>
      </div>
      <div class="modal-actions">
        <button type="submit">Save Changes</button>
        <button type="button" id="cancelEdit">Cancel</button>
      </div>
    </form>
  </div>
</div>

  </div>

</div>

<style>
/* ========== Layout ========== */
.beneficiaries-container {
  display: grid;
  grid-template-columns: 1fr 2fr;
  gap: 30px;
}

.beneficiary-form,
.beneficiary-list {
  background: #ffffff;
  border-radius: 12px;
  padding: 25px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
}

/* ========== Form Section ========== */
.beneficiary-form {
  background: #fff;
}

.form-group {
  display: flex;
  flex-direction: column;
  margin-bottom: 15px;
}

label {
  font-weight: 600;
  font-size: 14px;
  margin-bottom: 6px;
}

input,
select {
  border: 1px solid #d1d5db;
  border-radius: 6px;
  padding: 10px;
  font-size: 14px;
}

button {
  background-color: #2563eb;
  color: #fff;
  border: none;
  border-radius: 6px;
  padding: 10px;
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.2s;
}

button:hover {
  background-color: #1e40af;
}

/* ========== Beneficiary List ========== */
.beneficiary-list {
  overflow-x: auto;
}

.list-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.list-header h2 {
  font-size: 20px;
  font-weight: 700;
  color: #1e293b;
}

#searchBeneficiary {
  padding: 8px 12px;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  font-size: 14px;
  width: 240px;
  transition: border-color 0.2s;
}

#searchBeneficiary:focus {
  outline: none;
  border-color: #2563eb;
}

/* ========== Table ========== */
table {
  width: 100%;
  border-collapse: collapse;
  font-size: 14px;
}

thead {
  background-color: #f8fafc;
}

th {
  text-align: left;
  padding: 12px 14px;
  font-weight: 600;
  color: #475569;
  border-bottom: 2px solid #e2e8f0;
}

td {
  padding: 12px 14px;
  border-bottom: 1px solid #f1f5f9;
  color: #1e293b;
  white-space: nowrap;
  vertical-align: middle;
}

td button {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  margin-right: 6px;
  vertical-align: middle;

}

tr:nth-child(even) {
  background-color: #f9fafb;
}

tr:hover {
  background-color: #eef2ff;
  transition: background-color 0.2s;
}

/* ========== Buttons ========== */
.delete-btn {
  background-color: #ef4444;
  color: #fff;
  border: none;
  border-radius: 6px;
  padding: 6px 12px;
  font-size: 13px;
  cursor: pointer;
  transition: background-color 0.2s, transform 0.1s;
}

.delete-btn:hover {
  background-color: #dc2626;
  transform: scale(1.05);
}

.delete-btn:active {
  transform: scale(0.95);
}

.edit-btn {
  background-color: #10b981;
  color: #fff;
  border: none;
  border-radius: 6px;
  padding: 6px 12px;
  font-size: 13px;
  cursor: pointer;
  transition: background-color 0.2s, transform 0.1s;
}

.edit-btn:hover {
  background-color: #059669;
  transform: scale(1.05);
}

.edit-btn:active {
  transform: scale(0.95);
}

/* ========== Modal ========== */
.modal {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.4);
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.modal-content {
  background: white;
  padding: 25px;
  border-radius: 10px;
  width: 400px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
}

.modal-content h3 {
  margin-bottom: 15px;
  font-size: 18px;
  font-weight: 600;
  color: #1e293b;
}

.modal-actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  margin-top: 15px;
}

.modal-actions button {
  padding: 8px 12px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 14px;
  font-weight: 500;
}

.modal-actions button[type="submit"] {
  background-color: #2563eb;
  color: #fff;
}

.modal-actions #cancelEdit {
  background-color: #9ca3af;
  color: #fff;
}

/* ========== Responsive ========== */
@media (max-width: 900px) {
  .beneficiaries-container {
    grid-template-columns: 1fr;
  }

  #searchBeneficiary {
    width: 100%;
    margin-top: 10px;
  }

  table {
    font-size: 13px;
  }

  th,
  td {
    padding: 10px;
  }

  .modal-content {
    width: 90%;
  }
}
</style>

<script>
/* ========= Toast Notification ========= */
function showNotification(message, type = "success") {
  let notif = document.createElement("div");
  notif.className = `toast ${type}`;
  notif.textContent = message;
  document.body.appendChild(notif);
  setTimeout(() => notif.classList.add("show"), 50);
  setTimeout(() => {
    notif.classList.remove("show");
    setTimeout(() => notif.remove(), 400);
  }, 3500);
}

/* ========= Form Logic ========= */
const form = document.getElementById('beneficiaryForm');
const payoutSelect = document.getElementById('b_method');
const manualFields = document.getElementById('manualFields');
const userSelectGroup = document.getElementById('userSelectGroup');
const bankFields = document.getElementById('bankFields');
const currencyField = document.getElementById('currencyField');

payoutSelect.addEventListener('change', () => {
  const value = payoutSelect.value;

  if (value === 'wallet') {
    userSelectGroup.style.display = 'block';
    currencyField.style.display = 'none';
    manualFields.style.display = 'none';
    bankFields.style.display = 'none';
  } 
  else if (value === 'bank') {
    userSelectGroup.style.display = 'none';
    currencyField.style.display = 'block';
    manualFields.style.display = 'block';
    bankFields.style.display = 'block';
  } 
  else { // cash
    userSelectGroup.style.display = 'none';
    currencyField.style.display = 'block';
    manualFields.style.display = 'block';
    bankFields.style.display = 'none';
  }
});

/* ========= Add Beneficiary ========= */
form.addEventListener('submit', async (e) => {
  e.preventDefault();

  const payout = payoutSelect.value;
  if (!payout) {
    showNotification("Select a payout method.", "error");
    return;
  }

  const data = {
    isAccount: payout === 'wallet',
    payout_method: payout,
    account_phone: payout === 'wallet' ? document.getElementById('account_phone').value : null,
    full_name: payout !== 'wallet' ? document.getElementById('b_name').value : null,
    country:  payout !== 'wallet' ? document.getElementById('b_country').options[document.getElementById('b_country').selectedIndex].text : null,
    phone:    payout !== 'wallet' ? document.getElementById('b_contact').value : null,
    currency: payout !== 'wallet' ? document.getElementById('b_currency').value : null,
    bank_name: payout === 'bank' ? document.getElementById('b_bank_name').value : null,
    account_number: payout === 'bank' ? document.getElementById('b_account_number').value : null,
    _token: '{{ csrf_token() }}'
  };

  const res = await fetch('/beneficiaries', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json'},
    body: JSON.stringify(data)
  });

  const result = await res.json();
  if (result.success) {
    showNotification("Beneficiary added successfully.", "success");
    setTimeout(() => location.reload(), 2000);
  } else {
    showNotification(result.error || "Failed to add beneficiary.", "error");
  }
});

/* ========= Delete Beneficiary ========= */
document.addEventListener('click', async (e) => {
  if (e.target.classList.contains('delete-btn')) {
    const id = e.target.getAttribute('data-id');
    if (!confirm('Are you sure you want to delete this beneficiary?')) return;

    const res = await fetch(`/beneficiaries/${id}`, {
      method: 'DELETE',
      headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
    });

    const result = await res.json();
    if (result.success) {
      showNotification("Beneficiary deleted.", "success");
      e.target.closest('tr').remove();
    } else {
      showNotification(result.error || "Failed to delete beneficiary.", "error");
    }
  }
});

/* ========= Edit Modal ========= */
const modal = document.getElementById('editModal');
const editForm = document.getElementById('editForm');
const cancelEdit = document.getElementById('cancelEdit');

document.addEventListener('click', (e) => {
  if (e.target.classList.contains('edit-btn')) {
    const btn = e.target;
    document.getElementById('edit_id').value = btn.dataset.id;
    document.getElementById('edit_name').value = btn.dataset.name;
    document.getElementById('edit_country').value = btn.dataset.country;
    document.getElementById('edit_phone').value = btn.dataset.phone;
    document.getElementById('edit_currency').value = btn.dataset.currency;
    modal.style.display = 'flex';
  }
});

cancelEdit.addEventListener('click', () => modal.style.display = 'none');

editForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  const id = document.getElementById('edit_id').value;
  const data = {
    full_name: document.getElementById('edit_name').value,
    country: document.getElementById('edit_country').value,
    phone: document.getElementById('edit_phone').value,
    currency: document.getElementById('edit_currency').value,
  };

  const res = await fetch(`/beneficiaries/${id}`, {
    method: 'PUT',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': '{{ csrf_token() }}'
    },
    body: JSON.stringify(data)
  });

  const result = await res.json();
  if (result.success) {
    showNotification("Beneficiary updated successfully.", "success");
    modal.style.display = 'none';
    setTimeout(() => location.reload(), 2000);
  } else {
    showNotification(result.error || "Update failed.", "error");
  }
});
</script>

<style>
/* ===== Toast Notifications ===== */
.toast {
  position: fixed;
  top: 20px;
  right: 20px;
  padding: 14px 18px;
  border-radius: 6px;
  font-size: 14px;
  color: #fff;
  opacity: 0;
  transform: translateY(-10px);
  transition: opacity 0.3s ease, transform 0.3s ease;
  z-index: 9999;
}
.toast.show {
  opacity: 1;
  transform: translateY(0);
}
.toast.success {
  background-color: #16a34a; /* green */
  box-shadow: 0 2px 6px rgba(22,163,74,0.3);
}
.toast.error {
  background-color: #dc2626; /* red */
  box-shadow: 0 2px 6px rgba(220,38,38,0.3);
}
</style>

@endsection
