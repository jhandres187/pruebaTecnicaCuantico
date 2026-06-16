<?php
namespace App\Http\Controllers;

use OpenApi\Annotations as OA;

use App\Domain\Reservation\ReservationService;
use App\Models\Customer;
use App\Models\Professional;
use App\Models\Reservation;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;


class ReservationController extends Controller
{
    public function __construct(protected ReservationService $reservationService)
    {
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'service_id' => 'required|exists:services,id',
            'professional_id' => 'required|exists:professionals,id',
            'start_at' => 'required|date_format:Y-m-d H:i:s',
            'timezone' => 'sometimes|string',
        ]);

        $customer = Customer::findOrFail($data['customer_id']);
        $service = Service::findOrFail($data['service_id']);
        $professional = Professional::findOrFail($data['professional_id']);

        $tz = $data['timezone'] ?? 'America/Bogota';
        $startAt = Carbon::createFromFormat('Y-m-d H:i:s', $data['start_at'], $tz);

        $reservation = $this->reservationService->create($customer, $service, $professional, $startAt);

        return response()->json($reservation, 201);
    }

 
    public function cancel(Reservation $reservation)
    {
        $updated = $this->reservationService->cancel($reservation);

        return response()->json($updated);
    }

    public function index(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'from' => 'required|date_format:Y-m-d H:i:s',
            'to' => 'required|date_format:Y-m-d H:i:s',
            'timezone' => 'sometimes|string',
        ]);

        $tz = $data['timezone'] ?? 'America/Bogota';
        $from = Carbon::createFromFormat('Y-m-d H:i:s', $data['from'], $tz);
        $to = Carbon::createFromFormat('Y-m-d H:i:s', $data['to'], $tz);

        $results = $this->reservationService->list($customer, $from, $to);

        return response()->json($results);
    }
}
