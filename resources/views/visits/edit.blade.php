@extends('layouts.app')

@section('content')

    <div class="card">

        <h4>Edit Visit</h4>

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('visits.update', $visit->id) }}">
            @csrf
            @method('PUT')

            <div class="card-body">

                <h5>Visitor Info</h5>

                <input type="text" name="full_name" value="{{ $visit->visitor->full_name }}" class="form-control mb-2">

                <input type="text" name="contact_number" maxlength="11"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '')" value="{{ $visit->visitor->contact_number }}"
                    class="form-control mb-2">

                <input type="text" name="address" value="{{ $visit->visitor->address }}" class="form-control mb-2">

                <h5>Visit Info</h5>

                <input type="text" name="purpose" value="{{ $visit->purpose }}" class="form-control mb-2">

                <input type="text" name="person_to_visit" value="{{ $visit->person_to_visit }}"
                    class="form-control mb-2">


                <div class="col-md-4">
                    <div class="form-group">
                        <label>Department</label>
                        <select name="department" class="form-control" required>
                            <option value="">Select Department</option>
                            <option value="Registrar">Registrar</option>
                            <option value="Dean">Dean</option>
                            <option value="IT">IT</option>
                            <option value="Sas">Sas</option>
                            <option value="Cicte_office">Cicte Office</option>
                            <option value="Library">Library</option>
                        </select>
                    </div>
                </div>


                <button class="btn btn-primary">Update</button>
                <a href="{{ route('visits.index') }}" class="btn btn-secondary">Back</a>

            </div>

        </form>

    </div>

@endsection
