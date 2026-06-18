<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Vehicle - MAGERWA Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark py-3">
                    <h5 class="mb-0 fw-bold">Edit Vehicle Details</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('vehicles.update', $vehicle->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label text-muted small">Chassis Number</label>
                            <input type="text" name="chassis_number" class="form-control" value="{{ $vehicle->chassis_number }}" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small">Manufacturer</label>
                                <input type="text" name="manufacture_company" class="form-control" value="{{ $vehicle->manufacture_company }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small">Model Name</label>
                                <input type="text" name="model_name" class="form-control" value="{{ $vehicle->model_name }}" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label text-muted small">Year</label>
                                <input type="number" name="manufacture_year" class="form-control" value="{{ $vehicle->manufacture_year }}" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label text-muted small">Price (RWF)</label>
                                <input type="number" step="0.01" name="price" class="form-control" value="{{ $vehicle->price }}" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-warning fw-bold">Update Vehicle</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>