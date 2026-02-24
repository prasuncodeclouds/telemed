
@extends('patient.layouts.after-login-layout')

@section('unique-content')

<div class="container py-4">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <!-- Header -->
                    <h5 class="fw-semibold mb-3">Checkout</h5>
                    <p class="text-muted small">
                        Please confirm your shipping details to continue
                    </p>

                    <!-- Product Summary -->
                    <div class="border rounded p-3 mb-4 bg-light">
                        <div class="d-flex align-items-center mb-3">
                            <img src="{{ asset('assets/uploads/product/' . $medicine->product_image) }}" width="70" class="me-3">
                            <div>
                                <strong>{{ $medicine->name }}</strong><br>
                                ${{ number_format($medicine->price, 2) }}
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span>Total</span>
                            <strong>$ {{ number_format($medicine->price, 2) }}</strong>
                        </div>
                    </div>

                    <!-- Checkout Form -->
                    <form method="POST" action="{{ route('patient.submit') }}">
                        @csrf

                        <!-- Hidden CRM Fields -->
                        <input type="hidden" name="product_name" value="{{ $medicine->name }}">
                        <input type="hidden" name="product_price" value="{{ $medicine->price }}">
                        <input type="hidden" name="product_id" value="{{ $medicine->id }}">
                        <input type="hidden" name="currency" value="USD">
                        <input type="hidden" name="source" value="patient_portal">
                        

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">First Name</label>
                                <input type="text"
                                       class="form-control"
                                       name="ship_fname"
                                       value="{{  Auth::guard('patient')->user()->first_name }}"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Last Name</label>
                                <input type="text"
                                       class="form-control"
                                       name="ship_lname"
                                       value="{{ Auth::guard('patient')->user()->last_name }}"
                                       required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Email</label>
                                <input type="email"
                                       class="form-control"
                                       name="email"
                                       value="{{ Auth::guard('patient')->user()->email }}"
                                       required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Address</label>
                                <input type="text"
                                       class="form-control"
                                       name="ship_address1"
                                       placeholder="Street address"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">City</label>
                                <input type="text"
                                       class="form-control"
                                       name="ship_city"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">State</label>
                                <input type="text"
                                       class="form-control"
                                       name="ship_state"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Country</label>
                                <input type="text"
                                       class="form-control"
                                       name="ship_country"
                                       value="US"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Zip Code</label>
                                <input type="text"
                                       class="form-control"
                                       name="ship_zipcode"
                                       required>
                            </div>

                        </div>

                        <!-- Payment Details -->
                        <div class="card border-0 shadow-sm mt-4">
                            <div class="card-body">

                                <h6 class="fw-semibold mb-3">Payment Details</h6>

                                <div class="mb-3">
                                    <label class="form-label">Card Number</label>
                                    <input type="text"
                                           class="form-control"
                                           name="card_number"
                                           placeholder="1234 5678 9012 3456"
                                           maxlength="19"
                                           required
                                           autocomplete="off">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Cardholder Name</label>
                                    <input type="text"
                                           class="form-control"
                                           name="card_name"
                                           placeholder="Name on card"
                                           required
                                           autocomplete="off">
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Expiry Month (MM)</label>
                                        <input type="text"
                                               class="form-control"
                                               name="card_exp_month"
                                               placeholder="MM"
                                               maxlength="2"
                                               required
                                               autocomplete="off">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Expiry Year (YYYY)</label>
                                        <input type="text"
                                               class="form-control"
                                               name="card_exp_year"
                                               placeholder="YYYY"
                                               maxlength="4"
                                               required
                                               autocomplete="off">
                                    </div>

                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">
                                            CVV
                                            <span class="text-muted small">(3-4 digits)</span>
                                        </label>
                                        <input type="password"
                                               class="form-control"
                                               name="card_cvv"
                                               placeholder="***"
                                               maxlength="4"
                                               required
                                               autocomplete="off">
                                    </div>
                                </div>

                                <div class="mt-3 text-muted small">
                                    🔒 Your payment is secured and encrypted
                                </div>

                            </div>
                        </div>

                        <!-- CTA -->
                        <button class="btn btn-success w-100 mt-4">
                            Proceed to Payment
                        </button>

                        <p class="text-muted small text-center mt-3">
                            By continuing, you agree to our medical & privacy policies.
                        </p>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
