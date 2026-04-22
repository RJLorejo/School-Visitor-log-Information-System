@extends('layouts.public')

@section('content')
    <div class="container d-flex justify-content-center mt-3">
        <div class="card " style=" width: 350px;">
            <div id="printablePass" class="p-4 text-center bg-white" style="border: 2px dashed #333; width: 350px; border-radius: 15px;">
                <div class="text-center">

                    <button class="close">
                        <a href="/visitor-form" class="text-secondary">
                            <span aria-hidden="true">&times;</span>
                        </a>
                    </button>

                    <h4 class="font-weight-bold mb-0">GATE PASS</h4>
                    <small class="text-muted text-uppercase">Visitor Log Information System</small>
                </div>

                <hr style="border-top: 1px dashed #ccc;">

                <div class="py-2 text-center">
                    <h1 class="display-4 font-weight-bold text-primary">#{{ str_pad($visit->id, 4, '0', STR_PAD_LEFT) }}
                    </h1>
                    <p class="h5 mb-3">{{ $visit->visitor->full_name }}</p>

                    <div class="text-left small bg-light p-2 rounded">
                        <div class="d-flex justify-content-between">
                            <span>Purpose:</span> <strong>{{ $visit->purpose }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Person to Visit:</span> <strong>{{ $visit->person_to_visit }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Department:</span> <strong>{{ $visit->department }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>In:</span> <strong>{{ $visit->time_in }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Expires:</span> <strong>{{ $visit->expires_at }}</strong>
                        </div>
                    </div>
                </div>

                <div class="mt-2 text-center ">
                    <div id="qrcode">
                        @if ($visit->passcode)
                            {!! QrCode::size(100)->generate($visit->passcode) !!}
                        @else
                            <p class="text-danger">QR Code not available</p>
                        @endif
                    </div>

                    <p class="small mt-2 text-danger font-italic">Scan or show this to the Security Guard</p>
                </div>
            </div>

            <button class="btn btn-secondary btn-block mt-2" onclick="printAndRedirect()">
                <i class="fas fa-print"></i> Print Pass
            </button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/qrcode/build/qrcode.min.js"></script>
    <script>
        function printAndRedirect() {
            let printContents = document.getElementById('printablePass').outerHTML;
            let originalContents = document.body.innerHTML;

            document.body.innerHTML = `
        <div style="
            width: 100%;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: white;
        ">
            <div style="
                width: 300px;
                text-align: center; 
            ">
                ${printContents}
            </div>
        </div>
    `;

            setTimeout(() => {
                window.print();

                document.body.innerHTML = originalContents;

                setTimeout(() => {
                    window.location.href = "/visitor-form";
                }, 1000);

            }, 300); 
        }
    </script>
@endsection
