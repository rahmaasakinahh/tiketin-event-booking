<?php
namespace App\Models;
use CodeIgniter\Model;
class BookingModel extends Model{protected $table='bookings';protected $allowedFields=['booking_code','user_id','event_id','customer_name','customer_email','customer_phone','attendees','booking_date','subtotal','admin_fee','discount','total_amount','status','expired_at','paid_at']; }
