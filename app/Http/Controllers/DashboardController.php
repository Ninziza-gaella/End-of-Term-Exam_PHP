<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Vehicle;

class DashboardController extends Controller
{
    // 1. Display Dashboard Overview
    public function index()
    {
        $vehicles = Vehicle::with('client')->paginate(5);
        $clients = Client::all();
        
        return view('dashboard', compact('vehicles', 'clients'));
    }

    // 2. Store Newly Registered Client
    public function storeClient(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:clients,email',
            'phone'       => 'required|string|unique:clients,phone',
            'national_id' => 'required|string|unique:clients,national_id',
            'address'     => 'required|string|max:255',
        ]);

        Client::create($data);

        return redirect()->route('dashboard')->with('success', 'Client registered successfully!');
    }

    // 3. Store Newly Registered Vehicle
    public function storeVehicle(Request $request)
    {
        $data = $request->validate([
            'chassis_number'      => 'required|string|unique:vehicles,chassis_number',
            'manufacture_company' => 'required|string|max:255',
            'manufacture_year'    => 'required|integer|min:1900|max:' . date('Y'),
            'model_name'          => 'required|string|max:255',
            'price'               => 'required|numeric|min:0',
        ]);

        Vehicle::create($data);

        return redirect()->route('dashboard')->with('success', 'Vehicle registered successfully!');
    }

    // 4. Link Vehicle to Owner Client & Assign Plate Number
    public function linkVehicle(Request $request)
    {
        $request->validate([
            'vehicle_id'   => 'required|exists:vehicles,id',
            'client_id'    => 'required|exists:clients,id',
            'plate_number' => 'required|string|unique:vehicles,plate_number',
        ]);

        $vehicle = Vehicle::findOrFail($request->vehicle_id);
        
        $vehicle->update([
            'client_id'    => $request->client_id,
            'plate_number' => $request->plate_number,
        ]);

        return redirect()->route('dashboard')->with('success', 'Vehicle assignment linked successfully!');
    }

    // 5. Vehicle CRUD: Show Edit Form
    public function editVehicle($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        return view('vehicles.edit', compact('vehicle'));
    }

    // 6. Vehicle CRUD: Update Record
    public function updateVehicle(Request $request, $id)
    {
        $vehicle = Vehicle::findOrFail($id);
        
        $data = $request->validate([
            'chassis_number'      => 'required|string|unique:vehicles,chassis_number,' . $id,
            'manufacture_company' => 'required|string|max:255',
            'manufacture_year'    => 'required|integer|min:1900|max:' . date('Y'),
            'model_name'          => 'required|string|max:255',
            'price'               => 'required|numeric|min:0',
        ]);

        $vehicle->update($data);

        return redirect()->route('dashboard')->with('success', 'Vehicle details updated successfully!');
    }

    // 7. Vehicle CRUD: Delete Record
    public function deleteVehicle($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        $vehicle->delete();

        return redirect()->route('dashboard')->with('success', 'Vehicle record deleted successfully!');
    }

    // 8. Client CRUD: Show Edit Form
    public function editClient($id)
    {
        $client = Client::findOrFail($id);
        return view('clients.edit', compact('client'));
    }

    // 9. Client CRUD: Update Record
    public function updateClient(Request $request, $id)
    {
        $client = Client::findOrFail($id);
        
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:clients,email,' . $id,
            'phone'       => 'required|string|unique:clients,phone,' . $id,
            'national_id' => 'required|string|unique:clients,national_id,' . $id,
            'address'     => 'required|string|max:255',
        ]);

        $client->update($data);

        return redirect()->route('dashboard')->with('success', 'Client profile updated successfully!');
    }

    // 10. Client CRUD: Delete Record
    public function deleteClient($id)
    {
        $client = Client::findOrFail($id);
        $client->delete();

        return redirect()->route('dashboard')->with('success', 'Client profile deleted permanently!');
    }
}