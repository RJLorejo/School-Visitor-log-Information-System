@extends('layouts.app')

@section('content')
    <div class="card">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-warning">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('visits.store') }}">
            @csrf

            <div class="card-body p-4">

                <h5>Visitor Information</h5>

                <input type="text" name="full_name" value="{{ old('full_name') }}"  class="form-control mb-2" placeholder="Full Name" required>
                <input type="text" name="contact_number" value="{{ old('contact_number') }}"  maxlength="11"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="form-control mb-2"
                    placeholder="Contact Number" required>
                <input type="email" name="email" value="{{ old('email') }}"  class="form-control mb-2" placeholder="Email (optional)">
                <input type="text" name="address" value="{{ old('address') }}"  class="form-control mb-3" placeholder="Address" required>

                <h5>Visit Information</h5>

                <input type="text" name="purpose" value="{{ old('purpose') }}"  class="form-control mb-2" placeholder="Purpose of Visit" required>
                <input type="text" name="person_to_visit" value="{{ old('person_to_visit') }}"  class="form-control mb-2" placeholder="Person to Visit"
                    required>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Department</label>
                        <select name="department" class="form-control" required>
                            <option value="">Select Department</option>
                            <option value="Registrar">Registrar</option>
                            <option value="Dean">Dean</option>
                            <option value="IT">IT</option>
                            <option value="Sas">Sas</option>
                            <option value="Cicte_Office">Cicte Office</option>
                            <option value="Library">Library</option>
                        </select>
                    </div>
                </div>

                <button class="btn btn-success">Check-In</button>

                <a href="{{ route('visits.index') }}" class="btn btn-secondary">Back</a>

            </div>
        </form>
    </div>
@endsection
