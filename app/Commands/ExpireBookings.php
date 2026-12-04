<?php
namespace App\Commands;
use CodeIgniter\CLI\{BaseCommand,CLI};
class ExpireBookings extends BaseCommand{protected $group='TIKETIN';protected $name='bookings:expire';protected $description='Expire pending bookings and release stock';public function run(array $params){date_default_timezone_set('Asia/Jakarta');CLI::write('Expired: '.(new \App\Services\BookingService())->expireDue(),'green');}}
