<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Showtime;
use App\Models\Seat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    // Hiển thị trang chọn ghế
    public function selectSeats(Showtime $showtime)
    {
        $showtime->load(['movie', 'theater']);
        $theater = $showtime->theater;
        
        // Lấy tất cả ghế của rạp này
        $seats = Seat::where('theater_id', $theater->id)
            ->orderBy('row_number')
            ->orderBy('seat_number')
            ->get();
        
        // Lấy các ghế đã được đặt cho showtime này
        $bookedSeatIds = Booking::where('showtime_id', $showtime->id)
            ->where('payment_status', 'completed')
            ->with('seats')
            ->get()
            ->pluck('seats')
            ->flatten()
            ->pluck('id')
            ->toArray();
        
        return view('bookings.select-seats', compact('showtime', 'seats', 'bookedSeatIds'));
    }

    // Xử lý đặt vé
    public function store(Request $request, Showtime $showtime)
    {
        $validated = $request->validate([
            'selected_seats' => 'required|array|min:1',
            'selected_seats.*' => 'exists:seats,id',
        ]);
        
        // Parse JSON từ hidden input
        $selectedSeatIds = json_decode($request->selected_seats, true);
        
        if (empty($selectedSeatIds)) {
            return back()->withErrors(['selected_seats' => 'Vui lòng chọn ít nhất một ghế!']);
        }
        
        // Kiểm tra xem các ghế có available không
        $bookedSeatIds = Booking::where('showtime_id', $showtime->id)
            ->where('payment_status', 'completed')
            ->with('seats')
            ->get()
            ->pluck('seats')
            ->flatten()
            ->pluck('id')
            ->toArray();
        
        $conflictingSeats = array_intersect($selectedSeatIds, $bookedSeatIds);
        if (!empty($conflictingSeats)) {
            return back()->withErrors(['selected_seats' => 'Một số ghế đã được đặt rồi!']);
        }
        
        // Tính tổng tiền
        $seats = Seat::whereIn('id', $selectedSeatIds)->get();
        $totalAmount = 0;
        
        foreach ($seats as $seat) {
            if ($seat->seat_category == 'Gold') {
                $totalAmount += $showtime->gold_price;
            } elseif ($seat->seat_category == 'Platinum') {
                $totalAmount += $showtime->platinum_price;
            } else {
                $totalAmount += $showtime->box_price;
            }
        }
        
        // Tạo booking
        DB::beginTransaction();
        try {
            $booking = Booking::create([
                'user_id' => auth()->id(),
                'showtime_id' => $showtime->id,
                'booking_date' => now(),
                'total_amount' => $totalAmount,
                'payment_status' => 'pending',
            ]);
            
            // Gắn ghế vào booking
            $booking->seats()->attach($selectedSeatIds);
            
            DB::commit();
            
            return redirect()->route('bookings.payment', $booking)
                ->with('success', 'Chọn ghế thành công! Vui lòng thanh toán.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Có lỗi xảy ra khi đặt vé!']);
        }
    }
}