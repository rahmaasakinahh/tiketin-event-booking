<?php
namespace App\Models;
use CodeIgniter\Model;
class ETicketModel extends Model{protected $table='e_tickets';protected $allowedFields=['booking_item_id','ticket_code','attendee_name','attendee_email','qr_token','status','used_at']; }
