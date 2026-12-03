
@extends('customer.layout')

@section('content')

<style>
    .services-grid {
        width: 100%;
    }

    .service-card {
        min-width: 0;
        transition: 0.3s;
    }

    .service-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 5px 18px rgba(0,0,0,0.08);
    }

    .service-image {
        display: block;
    }

    .service-card-body {
        overflow-wrap: anywhere;
    }

    @media (max-width: 768px) {
        .services-grid {
            grid-template-columns: repeat(
                auto-fill,
                minmax(220px, 1fr)
            ) !important;
            gap: 15px !important;
        }
    }

    @media (max-width: 480px) {
        .services-heading h2 {
            font-size: 22px;
        }

        .services-heading p {
            font-size: 14px;
            line-height: 1.6;
        }

        .services-grid {
            grid-template-columns: 1fr !important;
        }

        .service-image {
            height: 190px !important;
        }

        .service-card-body {
            padding: 15px !important;
        }

        .service-card-body h3 {
            font-size: 19px;
        }

        .service-card-body a {
            padding: 10px 20px !important;
        }
    }
</style>


<div class="services-heading" style="margin-bottom:25px;">
    <h2 style="color:#17233d;">Browse Event Services</h2>
    <p style="color:#777; margin-top:8px;">
        Explore services and find the right vendors for your special events.
    </p>
</div>

@if($services->count() > 0)

    <div class="services-grid" style="display:grid; grid-template-columns:repeat(auto-fill,minmax(250px,1fr)); gap:20px;">

        @foreach($services as $service)

            <div class="service-card" style="background:white; border:1px solid #eee; border-radius:10px; overflow:hidden;">

                @if($service->service_image)
                    <img src="{{ asset('storage/' . $service->service_image) }}"
                         alt="{{ $service->service_name }}"
                         class="service-image"
                         style="width:100%; height:180px; object-fit:cover;">
                @else
                    <div style="height:180px; background:#f0ebff; display:flex; align-items:center; justify-content:center; color:#7655d9;">
                        No Image Available
                    </div>
                @endif

                <div class="service-card-body" style="padding:18px;">

                    <h3 style="color:#17233d; margin-bottom:10px;">
                        {{ $service->service_name }}
                    </h3>

                    <p style="color:#7655d9; margin-bottom:8px;">
                        {{ $service->category }}
                    </p>

                    <p style="color:#777; margin-bottom:12px;">
                        {{ Str::limit($service->description, 90) }}
                    </p>

                    <p style="margin-bottom:10px;">
                        <strong>Vendor:</strong>
                        {{ $service->vendor->vendorProfile->business_name ?? $service->vendor->name }}
                    </p>

                    <h3 style="color:#269653; margin-bottom:15px;">
                        Rs. {{ number_format($service->price, 2) }}
                    </h3>

                    <span style="display:inline-block; background:#e8f8ee; color:#269653; padding:7px 12px; border-radius:5px; font-size:13px;">
                        Available Service
                    </span><br>
                    <center>
            <a href="{{ route('customer.bookings.create', $service->id) }}"
   style="
       display: inline-block;
       background: #7655d9;
       color: #ffffff;
       padding: 10px 24px;
       border-radius: 7px;
       text-decoration: none;
       font-size: 14px;
       font-weight: 600;
       margin-top: 15px;
       transition: 0.3s;
   ">
    Book Now →
</a>
</center>

                </div>
            </div>

        @endforeach

    </div>

    <div style="margin-top:25px;">
        {{ $services->links() }}
    </div>

@else

    <div style="background:#f8f9fc; padding:40px; text-align:center; border-radius:10px;">
        <h3>No Services Available Yet</h3>
        <p style="color:#777; margin-top:10px;">
            Vendors have not added any active services yet.
        </p>
    </div>

@endif

@endsection
