@extends('layouts.admin')
@section('title', 'E-Raport | Tenant')
@section('content')
<form action="{{ route('super_admin.tenants.store') }}" method="POST">
    @csrf
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="card-tools">
                        <a href="{{ route('super_admin.tenants.index') }}" class="btn btn-sm btn-danger">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="npsn-input">NPSN</label>
                                <input type="text" name="npsn" class="form-control @error('npsn') is-invalid @enderror"
                                    id="npsn-input" value="{{ old('npsn') }}" placeholder="Ex: 12012345" required>
                                @error('npsn')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name-input">Name</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    id="name-input" value="{{ old('name') }}" placeholder="Ex: SD Negeri 1" required>
                                @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="level-input">Level</label>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="custom-control custom-radio">
                                            <input class="custom-control-input" type="radio" id="level_sd" name="level"
                                                value="SD">
                                            <label for="level_sd" class="custom-control-label">SD/MI</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="custom-control custom-radio">
                                            <input class="custom-control-input" type="radio" id="level_smp" name="level"
                                                value="SMP" checked>
                                            <label for="level_smp" class="custom-control-label">SMP/MTs/SLTP</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="custom-control custom-radio">
                                            <input class="custom-control-input" type="radio" id="level_sma" name="level"
                                                value="SMA">
                                            <label for="level_sma" class="custom-control-label">SMA/MA/SLTA</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection