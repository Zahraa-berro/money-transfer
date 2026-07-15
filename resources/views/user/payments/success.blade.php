@extends('layouts.user')

@section('title', 'Transfer Successful')
@section('page-title', 'Transfer Completed')

@section('page-content')

<div class="success-wrapper">

    <div class="success-card">

        <h2 class="title">Transfer Completed Successfully</h2>

        <p class="label">Tracking Code</p>
        <h3 class="tracking">{{ $transfer->tracking_code }}</h3>

        <p class="label">Amount Sent</p>
        <h3 class="amount">{{ number_format($transfer->amount,2) }} {{ $transfer->currency_from }}</h3>

        @if($transfer->payout_method === 'agent')
        <a href="{{ route('transfers.receipt', $transfer->id) }}"
           class="btn receipt-btn" target="_blank">
            Download Receipt
        </a>
        @endif

        <div class="rating-section">
            <p class="label">Rate Your Experience</p>

            <div class="stars" id="ratingStars">
                @for ($i=1; $i<=5; $i++)
                    <span class="star" data-value="{{ $i }}">★</span>
                @endfor
            </div>

            <textarea id="feedback_description" class="feedback-text" placeholder="Write your feedback (optional)..."></textarea>

            <button class="btn submit-rating-btn" id="submitRating">Submit Feedback</button>
        </div>

        <a href="{{ route('user.transfers') }}" class="back-btn">Back to Transfers</a>

    </div>

</div>


@endsection



<style>
.success-wrapper {
    display: flex;
    justify-content: center;
    padding: 40px;
}

.success-card {
    width: 100%;
    max-width: 480px;
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.title {
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 25px;
}

.label {
    font-size: 14px;
    color: #6b7280;
    margin-bottom: 4px;
}

.tracking, .amount {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 20px;
}

.star {
    font-size: 32px;
    cursor: pointer;
    color: #d1d5db;
}

.star.selected,
.star:hover,
.star.hovered {
    color: #fbbf24; /* bright yellow */
}


.btn {
    display: inline-block;
    width: 100%;
    padding: 12px;
    background: #2563eb;
    color: #fff;
    font-weight: 600;
    border-radius: 6px;
    margin-top: 10px;
    text-decoration: none;
    transition: background 0.2s;
}

.btn:hover {
    background: #1e40af;
}

.receipt-btn {
    background: #047857;
}

.receipt-btn:hover {
    background: #065f46;
}

.submit-rating-btn {
    background: #f59e0b;
}

.submit-rating-btn:hover {
    background: #d97706;
}

.back-btn {
    display: block;
    margin-top: 18px;
    font-size: 14px;
    text-decoration: none;
    color: #2563eb;
}
.feedback-text {
    width: 100%;
    height: 80px;
    margin-top: 15px;
    padding: 10px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    resize: none;
}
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


@section('scripts')
<script>
    let selectedRating = 0;

    document.addEventListener("DOMContentLoaded", function () {

        // 1) Load existing feedback (if any)
        fetch("{{ route('feedback.get') }}")
            .then(res => res.json())
            .then(data => {
                if (data.exists) {
                    selectedRating = data.feedback.rate;

                    // Pre-fill stars
                    for (let i = 1; i <= selectedRating; i++) {
                        document.querySelector(`.star[data-value="${i}"]`)
                                .classList.add("selected");
                    }
                    if (data.feedback.description){
                        console.log(data.feedback.description);
                        document.getElementById("feedback_description").value = data.feedback.description;
                    }
                }
            });

        // 2) Star hover + click logic
        document.querySelectorAll(".star").forEach(star => {

            star.addEventListener("mouseover", function () {
                let value = this.dataset.value;

                document.querySelectorAll(".star").forEach(s => s.classList.remove("hovered"));
                
                for (let i = 1; i <= value; i++) {
                    document.querySelector(`.star[data-value="${i}"]`).classList.add("hovered");
                }
            });

            star.addEventListener("mouseout", function () {
                document.querySelectorAll(".star").forEach(s => s.classList.remove("hovered"));
            });

            star.addEventListener("click", function () {
                selectedRating = parseInt(this.dataset.value);

                document.querySelectorAll(".star").forEach(s => s.classList.remove("selected"));

                for (let i = 1; i <= selectedRating; i++) {
                    document.querySelector(`.star[data-value="${i}"]`).classList.add("selected");
                }
            });
        });

        // 3) Submit rating
        document.getElementById("submitRating").addEventListener("click", function () {
            if (selectedRating === 0) {
                alert("Please select a rating.");
                return;
            }

            fetch("{{ route('feedback.store') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    rate: selectedRating,
                    description: document.getElementById('feedback_description').value, // optional for now
                })
            })
            .then(res => res.json())
            .then(data => {
                alert("Thank you for your feedback!");
                window.location.href = "{{ route('user.transfers') }}";
            });
        });

    });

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
    }, 1500);
  }
  showNotification("Transfer completed successfully!");
</script>
@endsection
