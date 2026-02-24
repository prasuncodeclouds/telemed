@extends('patient.layouts.after-login-layout')

@section('unique-content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm border-0 text-center p-4">
                <h2 class="fw-bold mb-3">Thank You!</h2>
                <p class="mb-4">Your order has been successfully placed.</p>

                <div class="mb-3">
                    <span class="fw-semibold">Order ID:</span> 
                    <span class="text-primary">{{ $orderId }}</span>
                </div>

                <p class="text-muted mb-4">
                    You will receive a confirmation email shortly. <br>
                    For any queries, contact our support team.
                </p>

                <a href="{{ route('patient.basicQuestion') }}" class="btn btn-success">
                    Go to Dashboard
                </a>
            </div>

        </div>
    </div>
</div>

@endsection
