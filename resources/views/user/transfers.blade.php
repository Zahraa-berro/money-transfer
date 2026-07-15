@extends('layouts.user')

@section('title', 'Send Money')
@section('page-title', 'New Transfer')

@section('page-content')
<div class="transfer-container">
  <div class="transfer-form">
    <h2>Send Money</h2>
    <form id="transferForm">
      @csrf

      <!-- Select Beneficiary -->
      <div class="form-group">
        <label for="beneficiary">Select Beneficiary</label>
        <select id="beneficiary" name="beneficiary" required>
          <option value="">Choose Beneficiary</option>
          @foreach($beneficiaries as $b)
            <option value="{{ $b->id }}"
                    data-method="{{ $b->isAccount ? 'wallet' : (!empty($b->bank_name) ? 'bank' : 'cash') }}"
                    data-name="{{ $b->isAccount ? $b->account->name : $b->full_name }}"
                    data-country="{{ $b->country ?? $b->account->country }}"
                    data-currency="{{ $b->isAccount ? $b->account->currency : $b->currency }}">
              {{ $b->isAccount ? $b->account->name : $b->full_name }}
              ({{ $b->isAccount ? 'Wallet to Wallet' : (!empty($b->bank_name) ? 'Bank Deposit' : 'Cash Pickup') }})
            </option>
          @endforeach
        </select>
        <input type="hidden" id="senderCurrency" value="{{ auth()->user()->currency }}">
        <input type="hidden" id="userBalance" value="{{ auth()->user()->wallet_balance }}">
                <input type="hidden" id="minLimit" value="{{ $minLimit }}">
        <input type="hidden" id="maxLimit" value="{{ $maxLimit }}">
        <input type="hidden" id="currencySymbol" value="{{ currency_symbol($userCurrency) }}">  
      </div>

      <!-- Dynamic Fields -->
      <div id="dynamicFields"></div>

      <!-- Balance and Limits Info -->
      <div class="info-box">
        <div class="info-item">
          <span class="info-label">Your Balance:</span>
          <span class="info-value" id="currentBalance">
              {{ currency_symbol($userCurrency) }}{{ number_format($convertedBalance, 2) }}
          </span>
        </div>
        <div class="info-item">
          <span class="info-label">Minimum Amount:</span>
         <span class="info-value">
            {{ currency_symbol($userCurrency) }}{{ number_format($minLimit, 2) }}
        </span>
        </div>
        <div class="info-item">
          <span class="info-label">Maximum Amount:</span>
          <span class="info-value">
              {{ currency_symbol($userCurrency) }}{{ number_format($maxLimit, 2) }}
          </span>
        </div>
      </div>

      <button type="submit" id="submit-btn">Continue</button>
    </form>
  </div>

  <div class="transfer-summary">
    <h3>Transfer Summary</h3>
    <div class="summary-box">
      <p><strong>Beneficiary:</strong> <span id="summary-name">—</span></p>
      <p><strong>Country:</strong> <span id="summary-country">—</span></p>
      <p><strong>Method:</strong> <span id="summary-method">—</span></p>
      <p><strong>Amount:</strong> <span id="summary-amount">—</span></p>
      <p><strong>Total Fee:</strong> 
          <span id="summary-total-fee">—</span> 
          <small id="summary-fee-breakdown" style="color: gray;"></small>
      </p>
      <p><strong>Total Debit:</strong> <span id="summary-total-debit">—</span></p>
      <p style="color: red;" id="summary-converted"></p>
      
      <!-- Balance Check Result -->
      <div id="balance-check" style="display: none;">
        <p><strong>Balance Check:</strong> <span id="balance-status" style="font-weight: bold;"></span></p>
        <p id="balance-details" style="font-size: 12px; color: #666;"></p>
      </div>
    </div>
  </div>
</div>

<style>
  .transfer-container {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 30px;
  }
  .transfer-form, .transfer-summary {
    background-color: #fff;
    border-radius: 10px;
    padding: 25px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
  }
  .transfer-form h2, .transfer-summary h3 {
    margin-bottom: 20px;
    font-size: 20px;
  }
  .form-group {
    margin-bottom: 18px;
    display: flex;
    flex-direction: column;
  }
  .form-group label {
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 6px;
  }
  .form-group input, .form-group select, .form-group textarea {
    border: 1px solid #d1d5db;
    border-radius: 6px;
    padding: 10px;
    font-size: 14px;
  }
  button {
    background-color: #2563eb;
    border: none;
    color: #fff;
    font-weight: 600;
    padding: 12px;
    border-radius: 6px;
    width: 100%;
    cursor: pointer;
    transition: background 0.2s;
  }
  button:hover:not(:disabled) {
    background-color: #1e40af;
  }
  button:disabled {
    background-color: #9ca3af;
    cursor: not-allowed;
  }
  .summary-box {
    background-color: #f9fafb;
    padding: 15px;
    border-radius: 8px;
    line-height: 1.6;
  }
  .info-box {
    background-color: #f0f9ff;
    border: 1px solid #bae6fd;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 20px;
  }
  .info-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 8px;
  }
  .info-item:last-child {
    margin-bottom: 0;
  }
  .info-label {
    font-size: 13px;
    color: #475569;
  }
  .info-value {
    font-size: 13px;
    font-weight: 600;
    color: #1e40af;
  }
  .amount-error {
    color: #dc2626;
    font-size: 12px;
    margin-top: 5px;
    display: none;
  }
  @media (max-width: 900px) {
    .transfer-container { grid-template-columns: 1fr; }
  }
</style>

@section('scripts')
<script>
  const beneficiarySelect = document.getElementById('beneficiary');
  const dynamicFields = document.getElementById('dynamicFields');
  const submitBtn = document.getElementById('submit-btn');
  const MIN_AMOUNT = Number(document.getElementById('minLimit').value);
  const MAX_AMOUNT = Number(document.getElementById('maxLimit').value);
  const CURRENCY_SYMBOL = document.getElementById('currencySymbol').value;

  // ===== Notification System =====
  function showNotification(message, type = "success") {
    let notif = document.createElement("div");
    notif.className = `toast ${type}`;
    notif.textContent = message;
    document.body.appendChild(notif);
    setTimeout(() => notif.classList.add("show"), 50);
    setTimeout(() => {
      notif.classList.remove("show");
      setTimeout(() => notif.remove(), 400);
    }, 500);
  }

  // ===== Amount Validation =====
  function validateAmount(amount) {
    if (!amount || amount <= 0) {
      return { valid: false, message: 'Please enter a valid amount.' };
    }
    
    if (amount < MIN_AMOUNT) {
      return { 
        valid: false, 
        message: `Minimum transfer amount is ${CURRENCY_SYMBOL + MIN_AMOUNT.toFixed(2)}` 
      };
    }
    
    if (amount > MAX_AMOUNT) {
      return { 
        valid: false, 
        message: `Maximum transfer amount is ${CURRENCY_SYMBOL + MAX_AMOUNT.toFixed(2)}` 
      };
    }
    
    return { valid: true, message: '' };
  }

  // ===== Balance Check =====
    function checkBalance(totalDebit) {
      const userBalance = parseFloat(document.getElementById('userBalance').value);
      const CURRENCY_SYMBOL = document.getElementById('currencySymbol').value;

      const balanceCheck = document.getElementById('balance-check');
      const balanceStatus = document.getElementById('balance-status');
      const balanceDetails = document.getElementById('balance-details');

      if (totalDebit > userBalance) {
          balanceStatus.textContent = '❌ Insufficient Balance';
          balanceStatus.style.color = '#dc2626';
          balanceDetails.textContent =
              `Available: ${CURRENCY_SYMBOL}${userBalance.toFixed(2)} | Required: ${CURRENCY_SYMBOL}${totalDebit.toFixed(2)}`;
          balanceCheck.style.display = 'block';
          submitBtn.disabled = true;
          return false;
      } else {
          balanceStatus.textContent = '✅ Sufficient Balance';
          balanceStatus.style.color = '#16a34a';
          balanceDetails.textContent =
              `Available: ${CURRENCY_SYMBOL}${userBalance.toFixed(2)} | Required: ${CURRENCY_SYMBOL}${totalDebit.toFixed(2)}`;
          balanceCheck.style.display = 'block';
          submitBtn.disabled = false;
          return true;
      }
  }


  // ===== Dynamic field builder =====
  beneficiarySelect.addEventListener('change', () => {
    const selected = beneficiarySelect.options[beneficiarySelect.selectedIndex];
    const balanceCheck = document.getElementById('balance-check');
    
    if (!selected.value) {
      dynamicFields.innerHTML = '';
      document.getElementById('summary-name').textContent = '—';
      document.getElementById('summary-country').textContent = '—';
      document.getElementById('summary-method').textContent = '—';
      document.getElementById('summary-amount').textContent = '—';
      document.getElementById('summary-converted').textContent = '';
      document.getElementById('summary-total-fee').textContent = '—';
      document.getElementById('summary-total-debit').textContent = '—';
      document.getElementById('summary-fee-breakdown').textContent = '';
      balanceCheck.style.display = 'none';
      submitBtn.disabled = false;
      return;
    }
    
    const method = selected.dataset.method;
    const name = selected.dataset.name;
    const country = selected.dataset.country;
    const benefCurrency = selected.dataset.currency;
    const senderCurr = document.getElementById('senderCurrency').value;

    document.getElementById('summary-name').textContent = name;
    document.getElementById('summary-country').textContent = country;
    document.getElementById('summary-method').textContent =
      method === 'wallet' ? 'Wallet to Wallet' :
      method === 'cash' ? 'Cash Pickup' : 'Bank Deposit';

    let html = `
      <div class="form-group">
        <label for="amount">Amount (${senderCurr})</label>
        <input type="number" id="amount" name="amount" min="${MIN_AMOUNT}" max="${MAX_AMOUNT}" step="0.01" required
               placeholder="Enter amount between ${CURRENCY_SYMBOL + MIN_AMOUNT} - ${CURRENCY_SYMBOL + MAX_AMOUNT}">
        <div class="amount-error" id="amount-error"></div>
      </div>
    `;

    if (method === 'cash') {
      html += `
        <div class="form-group">
          <label for="paymentMethod">Payment Method</label>
          <select id="paymentMethod" name="paymentMethod" required>
            <option value="">Select</option>
            <option value="card">Credit / Debit Card</option>
            <option value="wallet">Wallet</option>
          </select>
        </div>
      `;
    }

    html += `
      <div class="form-group">
        <label for="notes">Notes (optional)</label>
        <textarea id="notes" name="notes" rows="3" placeholder="Add a note"></textarea>
      </div>
    `;

    dynamicFields.innerHTML = html;
    balanceCheck.style.display = 'none';
    submitBtn.disabled = false;

    const amountInput = document.getElementById('amount');
    const amountError = document.getElementById('amount-error');

    amountInput.addEventListener('input', async (e) => {
      const amount = parseFloat(e.target.value);
      const validation = validateAmount(amount);

      // Clear previous error
      amountError.style.display = 'none';
      amountError.textContent = '';
      document.getElementById('balance-check').style.display = 'none';
      submitBtn.disabled = false;

      if (!validation.valid) {
        if (amount > 0) {
          amountError.textContent = validation.message;
          amountError.style.display = 'block';
        }
        document.getElementById('summary-amount').textContent = '—';
        document.getElementById('summary-converted').textContent = '';
        document.getElementById('summary-total-fee').textContent = '—';
        document.getElementById('summary-total-debit').textContent = '—';
        document.getElementById('summary-fee-breakdown').textContent = '';
        return;
      }

      // Update amount in summary
      document.getElementById('summary-amount').textContent = amount + ' ' + senderCurr;

      // Calculate exchange rate for all methods
      const result = await calculateExchange(amount, senderCurr, benefCurrency);
      
      if (result && result.success) {
        document.getElementById('summary-converted').textContent =
          'Converted Amount: ' + result.converted + ' ' + benefCurrency;
      } else {
        document.getElementById('summary-converted').textContent = '';
      }

      // Calculate fees based on method
      let feeEndpoint = method === 'wallet' ? '/fee/wallet' : '/fee/agent';
      
      try {
        const feeRes = await fetch(feeEndpoint, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
          },
          body: JSON.stringify({ amount: amount, currency_from: senderCurr })
        });
        
        const feeData = await feeRes.json();

        if (feeData.success) {
          document.getElementById("summary-total-fee").textContent = feeData.total_fee + " " + senderCurr;
          document.getElementById("summary-fee-breakdown").textContent = " (" + feeData.breakdown + ")";
          document.getElementById("summary-total-debit").textContent = feeData.total_debit + " " + senderCurr;
          
          // Check balance after calculating total debit
          if (method === 'wallet' || (method === 'cash' && document.getElementById('paymentMethod')?.value === 'wallet')) {
            checkBalance(parseFloat(feeData.total_debit));
          } else {
            document.getElementById('balance-check').style.display = 'none';
            submitBtn.disabled = false;
          }
        }
      } catch (error) {
        console.error('Fee calculation error:', error);
        showNotification('Error calculating fees. Please try again.', 'error');
      }
    });

    // For cash transfers with wallet payment, check balance when payment method changes
    if (method === 'cash') {
      const paymentMethodSelect = document.getElementById('paymentMethod');
      paymentMethodSelect.addEventListener('change', async () => {
        const amount = parseFloat(amountInput.value);
        if (amount && paymentMethodSelect.value === 'wallet') {
          const feeRes = await fetch('/fee/agent', {
            method: "POST",
            headers: {
              "Content-Type": "application/json",
              "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ amount: amount, currency_from: senderCurr })
          });
          
          const feeData = await feeRes.json();
          if (feeData.success) {
            checkBalance(parseFloat(feeData.total_debit));
          }
        } else {
          document.getElementById('balance-check').style.display = 'none';
          submitBtn.disabled = false;
        }
      });
    }
  });

  // ===== Form submission handler =====
  document.getElementById('transferForm').addEventListener('submit', async (e) => {
    e.preventDefault();

    const selected = beneficiarySelect.options[beneficiarySelect.selectedIndex];
    if (!selected.value) {
      showNotification("Please select a beneficiary.", "error");
      return;
    }

    const amountInput = document.getElementById('amount');
    const amount = parseFloat(amountInput?.value);
    const notes = document.getElementById('notes')?.value || '';
    const paymentMethod = document.getElementById('paymentMethod')?.value || null;
    const method = selected.dataset.method;
    const benefCurrency = selected.dataset.currency;
    const senderCurr = document.getElementById('senderCurrency').value;

    // Final amount validation
    const validation = validateAmount(amount);
    if (!validation.valid) {
      showNotification(validation.message, "error");
      return;
    }

    // For wallet payments, double-check balance
    if (method === 'wallet' || (method === 'cash' && paymentMethod === 'wallet')) {
      const userBalance = parseFloat(document.getElementById('userBalance').value);
      let totalDebit = amount;
      
      // Calculate total debit including fees
      try {
        const feeEndpoint = method === 'wallet' ? '/fee/wallet' : '/fee/agent';
        const feeRes = await fetch(feeEndpoint, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
          },
          body: JSON.stringify({ amount: amount, currency_from: senderCurr })
        });
        
        const feeData = await feeRes.json();
        if (feeData.success) {
          totalDebit = parseFloat(feeData.total_debit);
        }
      } catch (error) {
        console.error('Fee calculation error:', error);
      }

      const CURRENCY_SYMBOL = document.getElementById('currencySymbol').value;

      if (totalDebit > userBalance) {
          showNotification(
              `Insufficient balance. Available: ${CURRENCY_SYMBOL}${userBalance.toFixed(2)}, Required: ${CURRENCY_SYMBOL}${totalDebit.toFixed(2)}`,
              "error"
          );
          return;
      }

    }

    // Calculate exchange rate
    const result = await calculateExchange(amount, senderCurr, benefCurrency);
    if (!result || !result.success) {
      showNotification("Error calculating exchange rate. Please try again.", "error");
      return;
    }

    let endpoint = '';
    let body = {};

    if (method === 'wallet') {
      endpoint = '/transfers/wallet';
      body = {
        beneficiary_id: selected.value,
        amount: amount,
        notes: notes,
        rate: result.rate,
        exchanged_ammount: result.converted,
        currency_from: senderCurr,
        currency_to: benefCurrency
      };
    } else if (method === 'cash') {
      endpoint = '/transfers/cash';
      body = {
        beneficiary_id: selected.value,
        amount: amount,
        payment_method: paymentMethod,
        notes: notes
      };
    } else if (method === 'bank') {
      endpoint = '/transfers/bank';
      body = {
        beneficiary_id: selected.value,
        amount: amount,
        notes: notes
      };
    }

    try {
      submitBtn.disabled = true;
      submitBtn.textContent = 'Processing...';

      const res = await fetch(endpoint, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',   // ← REQUIRED
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(body)
      });

      const result = await res.json();

      if (result.redirect) {
        window.location.href = result.redirect;
        return;
      }

      if (result.success) {
        showNotification(result.message || "Transfer created successfully.", "success");
        if (result.receipt_url) {
          window.open(result.receipt_url, '_blank');
        }
        window.location.href = result.redirect;
      } else {
        showNotification(result.error || "Transfer failed.", "error");
      }
    } catch (err) {
      console.error(err);
      showNotification("An unexpected error occurred.", "error");
    } finally {
      submitBtn.disabled = false;
      submitBtn.textContent = 'Continue';
    }
  });

  async function calculateExchange(amount, fromCurr, toCurr) {
    try {
      const response = await fetch("{{ url('exchange/calculate') }}", {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ from: fromCurr, to: toCurr, amount: amount })
      });

      return await response.json();
    } catch (error) {
      console.error('Exchange calculation error:', error);
      return { success: false, error: 'Failed to calculate exchange rate' };
    }
  }
</script>
@endsection
<style>
/* ===== Toast Notification Styling ===== */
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
  background-color: #16a34a;
  box-shadow: 0 2px 6px rgba(22,163,74,0.3);
}
.toast.error {
  background-color: #dc2626;
  box-shadow: 0 2px 6px rgba(220,38,38,0.3);
}
</style>

@endsection