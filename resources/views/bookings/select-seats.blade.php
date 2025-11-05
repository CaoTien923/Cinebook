@extends('layouts.app')

@section('title', 'Select Seats')

@section('content')
<div class="row">
    <div class="col-md-8">
        <h2>Select Seats - {{ $showtime->movie->title }}</h2>
        <p><strong>Theater:</strong> {{ $showtime->theater->name }}</p>
        <p><strong>Date:</strong> {{ $showtime->show_date->format('d/m/Y') }}</p>
        <p><strong>Time:</strong> {{ date('H:i', strtotime($showtime->show_time)) }}</p>
        
        <hr>
        

        <div class="text-center mb-4">
            <div class="bg-secondary text-white p-3 rounded">
                    <h4>SCREEN AREA</h4>
            </div>
        </div>
        
        <form id="seatForm" action="{{ route('bookings.store', $showtime) }}" method="POST"
              data-gold-price="{{ $showtime->gold_price }}"
              data-platinum-price="{{ $showtime->platinum_price }}"
              data-box-price="{{ $showtime->box_price }}">
            @csrf
            
            <div class="seat-map mb-4">
                @php
                    $currentRow = null;
                @endphp
                
                @foreach($seats as $seat)
                    @if($currentRow !== $seat->row_number)
                        @if($currentRow !== null)
                            </div>
                        @endif
                        <div class="row mb-2">
                            <div class="col-1 text-center"><strong>{{ $seat->row_number }}</strong></div>
                            <div class="col-11">
                        @php
                            $currentRow = $seat->row_number;
                        @endphp
                    @endif
                    
                    @php
                        $isBooked = in_array($seat->id, $bookedSeatIds);
                        $seatClass = 'seat';
                        if ($isBooked) {
                            $seatClass .= ' booked';
                        }
                    @endphp
                    
                    <button type="button" 
                            class="btn btn-sm seat-btn {{ $seat->seat_category }} {{ $isBooked ? 'booked' : 'available' }}"
                            data-seat-id="{{ $seat->id }}"
                            data-seat-number="{{ $seat->seat_number }}"
                            data-category="{{ $seat->seat_category }}"
                            {{ $isBooked ? 'disabled' : '' }}
                            style="margin: 2px; min-width: 40px;">
                        {{ str_replace($seat->row_number, '', $seat->seat_number) }}
                    </button>
                @endforeach
                            </div>
                        </div>
            </div>
            
            <div class="selected-seats mb-3">
                <h5>Selected Seats:</h5>
                <div id="selectedSeatsList" class="mb-3"></div>
                <div class="mb-3">
                    <strong>Total Amount: $<span id="totalAmount">0</span></strong>
                </div>
            </div>
            
            <input type="hidden" name="selected_seats" id="selectedSeatsInput">
            
            <button type="submit" class="btn btn-primary" id="submitBtn" disabled>Continue to Payment</button>
            <a href="{{ route('showtimes.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Notes</h5>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <button class="btn btn-sm available" style="pointer-events: none;" disabled>Empty Seat</button>
                    <span> - Can be selected</span>
                </div>
                <div class="mb-2">
                    <button class="btn btn-sm selected" style="pointer-events: none;" disabled>Selected Seats</button>
                    <span> - Selected</span>
                </div>
                <div class="mb-2">
                    <button class="btn btn-sm booked" style="pointer-events: none;" disabled>Booked Seats</button>
                    <span> - Booked</span>
                </div>
                <hr>
                <div class="mb-2">
                    <strong>Ticket Price:</strong>
                </div>
                <div>Gold: ${{ number_format($showtime->gold_price, 0, ',', '.') }}</div>
                <div>Platinum: ${{ number_format($showtime->platinum_price, 0, ',', '.') }}</div>
                <div>Box: ${{ number_format($showtime->box_price, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<style>
.seat-btn {
    transition: all 0.3s;
}

.seat-btn.available {
    background-color: #28a745;
    color: white;
    border-color: #28a745;
}

.seat-btn.available:hover {
    background-color: #218838;
    transform: scale(1.1);
}

.seat-btn.selected {
    background-color: #007bff;
    color: white;
    border-color: #007bff;
}

.seat-btn.booked {
    background-color: #dc3545;
    color: white;
    border-color: #dc3545;
    cursor: not-allowed;
    opacity: 0.6;
}

.seat-btn.booked:hover {
    transform: none;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const seatForm = document.getElementById('seatForm');
    const seatButtons = document.querySelectorAll('.seat-btn.available');
    const selectedSeatsInput = document.getElementById('selectedSeatsInput');
    const selectedSeatsList = document.getElementById('selectedSeatsList');
    const totalAmountElement = document.getElementById('totalAmount');
    const submitBtn = document.getElementById('submitBtn');
    
    // Get prices from form data attributes
    const prices = {
        'Gold': parseFloat(seatForm.dataset.goldPrice),
        'Platinum': parseFloat(seatForm.dataset.platinumPrice),
        'Box': parseFloat(seatForm.dataset.boxPrice)
    };
    
    let selectedSeats = [];
    
    seatButtons.forEach(button => {
        button.addEventListener('click', function() {
            const seatId = parseInt(this.dataset.seatId);
            const seatNumber = this.dataset.seatNumber;
            const category = this.dataset.category;
            
            const seatIndex = selectedSeats.findIndex(s => s.id === seatId);
            
            if (seatIndex > -1) {
                // Deselect
                selectedSeats.splice(seatIndex, 1);
                this.classList.remove('selected');
                this.classList.add('available');
            } else {
                // Select
                selectedSeats.push({
                    id: seatId,
                    number: seatNumber,
                    category: category
                });
                this.classList.remove('available');
                this.classList.add('selected');
            }
            
            updateSelectedSeats();
        });
    });
    
    function updateSelectedSeats() {
        // Update selected seats list
        if (selectedSeats.length === 0) {
            selectedSeatsList.innerHTML = '<span class="text-muted">No seats selected</span>';
            submitBtn.disabled = true;
        } else {
            const seatsHtml = selectedSeats.map(seat => 
                `<span class="badge bg-primary me-2">${seat.number} (${seat.category})</span>`
            ).join('');
            selectedSeatsList.innerHTML = seatsHtml;
            submitBtn.disabled = false;
        }
        
        // Calculate total amount
        let total = 0;
        selectedSeats.forEach(seat => {
            total += prices[seat.category];
        });
        totalAmountElement.textContent = total.toLocaleString('en-US');
        
        // Update hidden input
        selectedSeatsInput.value = JSON.stringify(selectedSeats.map(s => s.id));
    }
    
    // Initialize
    updateSelectedSeats();
});
</script>
@endsection