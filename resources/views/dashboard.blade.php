<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> MAGERWA Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', system-ui, sans-serif; }
        .navbar-brand { font-weight: 700; letter-spacing: 0.5px; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .card-header { border-top-left-radius: 12px !important; border-top-right-radius: 12px !important; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="bi bi-speedometer2 me-2"></i>MAGERWA Admin</a>
            <div class="d-flex align-items-center">
                <span class="text-light me-3 d-none d-sm-inline">Welcome, <strong>{{ Auth::user()->name }}</strong></span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-light btn-sm" type="submit"><i class="bi bi-box-arrow-right"></i> Logout</button>
                </form>
            </div>
        </div>
    </nav>


    <div class="container my-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="card-title mb-0"><i class="bi bi-person-plus-fill me-2"></i>Register Client</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('clients.store') }}" method="POST">
                            @csrf
                            <div class="mb-2"><input type="text" name="name" class="form-control form-control-sm" placeholder="Full Name" required></div>
                            <div class="mb-2"><input type="email" name="email" class="form-control form-control-sm" placeholder="Email Address" required></div>
                            <div class="mb-2"><input type="text" name="phone" class="form-control form-control-sm" placeholder="Phone Number" required></div>
                            <div class="mb-2"><input type="text" name="national_id" class="form-control form-control-sm" placeholder="National ID" required></div>
                            <div class="mb-3"><input type="text" name="address" class="form-control form-control-sm" placeholder="Physical Address" required></div>
                            <button type="submit" class="btn btn-primary btn-sm w-100">Save Client</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-header bg-success text-white py-3">
                        <h5 class="card-title mb-0"><i class="bi bi-car-front-fill me-2"></i>Register Vehicle</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('vehicles.store') }}" method="POST">
                            @csrf
                            <div class="mb-2"><input type="text" name="chassis_number" class="form-control form-control-sm" placeholder="Chassis Number" required></div>
                            <div class="mb-2"><input type="text" name="manufacture_company" class="form-control form-control-sm" placeholder="Manufacturer (e.g. Toyota)" required></div>
                            <div class="mb-2"><input type="number" name="manufacture_year" class="form-control form-control-sm" placeholder="Year" required></div>
                            <div class="mb-2"><input type="text" name="model_name" class="form-control form-control-sm" placeholder="Model Name" required></div>
                            <div class="mb-3"><input type="number" step="0.01" name="price" class="form-control form-control-sm" placeholder="Price" required></div>
                            <button type="submit" class="btn btn-success btn-sm w-100">Save Vehicle</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-header bg-dark text-white py-3">
                        <h5 class="card-title mb-0"><i class="bi bi-link-45deg me-2"></i>Assign Ownership</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('vehicles.link') }}" method="POST">
                            @csrf
                            <div class="mb-2">
                                <label class="small text-muted">Select Unlinked Vehicle</label>
                                <select name="vehicle_id" class="form-select form-select-sm" required>
                                    @foreach($vehicles->whereNull('client_id') as $v)
                                        <option value="{{ $v->id }}">{{ $v->manufacture_company }} {{ $v->model_name }} ({{ $v->chassis_number }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="small text-muted">Select Owner</label>
                                <select name="client_id" class="form-select form-select-sm" required>
                                    @foreach($clients as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->national_id }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="small text-muted">Assign Plate Number</label>
                                <input type="text" name="plate_number" class="form-control form-control-sm" placeholder="e.g. RAA 123A" required>
                            </div>
                            <button type="submit" class="btn btn-dark btn-sm w-100">Link Assignment</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-secondary"><i class="bi bi-table me-2"></i>Registered MAGERWA Log Overview</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Vehicle Model</th>
                            <th>Chassis Number</th>
                            <th>Price</th>
                            <th>Owner Client</th>
                            <th>National ID</th>
                            <th>Plate Assignment</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                   <tbody>
                        @forelse($vehicles as $vehicle)
                        <tr>
                            <td><strong>{{ $vehicle->manufacture_company }}</strong> {{ $vehicle->model_name }} ({{ $vehicle->manufacture_year }})</td>
                            <td><code>{{ $vehicle->chassis_number }}</code></td>
                            <td>RWF {{ number_format($vehicle->price) }}</td>
                            <td>{{ $vehicle->client->name ?? '---' }}</td>
                            <td><small class="text-muted">{{ $vehicle->client->national_id ?? '---' }}</small></td>
                            <td>
                                @if($vehicle->plate_number)
                                    <span class="badge bg-success px-2 py-1 fs-7">{{ $vehicle->plate_number }}</span>
                                @else
                                    <span class="badge bg-warning text-dark px-2 py-1 fs-7">Unassigned</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('vehicles.edit', $vehicle->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('vehicles.delete', $vehicle->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this vehicle?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No vehicle configurations found in system context.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white py-3">
                {{ $vehicles->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
    <div class="card mt-5 mb-5">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-secondary"><i class="bi bi-people-fill me-2"></i>Registered Clients Directory</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Client Name</th>
                            <th>Email Address</th>
                            <th>Phone Number</th>
                            <th>National ID</th>
                            <th>Physical Address</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clients as $client)
                        <tr>
                            <td><strong>{{ $client->name }}</strong></td>
                            <td>{{ $client->email }}</td>
                            <td>{{ $client->phone }}</td>
                            <td><code>{{ $client->national_id }}</code></td>
                            <td>{{ $client->address }}</td>
                            <td>
                                <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('clients.delete', $client->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this client profile permanently?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No client records found in database registry.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>