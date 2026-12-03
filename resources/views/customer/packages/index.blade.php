
@extends('customer.layout')

@section('content')

<style>
    .packages-grid {
        width: 100%;
    }

    .package-card {
        min-width: 0;
        overflow-wrap: anywhere;
        transition: 0.3s;
    }

    .package-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 5px 18px rgba(0,0,0,0.08);
    }

    @media (max-width: 768px) {
        .packages-grid {
            grid-template-columns: repeat(
                auto-fill,
                minmax(220px, 1fr)
            ) !important;
            gap: 15px !important;
        }
    }

    @media (max-width: 480px) {
        .packages-heading h2 {
            font-size: 22px;
        }

        .packages-heading p {
            font-size: 14px;
            line-height: 1.6;
        }

        .packages-grid {
            grid-template-columns: 1fr !important;
        }

        .package-card {
            padding: 16px !important;
        }

        .package-card h3 {
            font-size: 19px;
        }

        .package-card p {
            font-size: 14px;
            line-height: 1.6;
        }
    }
</style>


<div class="packages-heading" style="margin-bottom:25px;">
    <h2 style="color:#17233d;">Available Packages</h2>
    <p style="color:#777; margin-top:8px;">
        Explore vendor packages and choose the best option for your event.
    </p>
</div>

@if($packages->count() > 0)

    <div class="packages-grid" style="display:grid; grid-template-columns:repeat(auto-fill,minmax(250px,1fr)); gap:20px;">

        @foreach($packages as $package)

            <div class="package-card" style="background:white; border:1px solid #eee; border-radius:10px; padding:20px;">

                <h3 style="color:#17233d; margin-bottom:12px;">
                    {{ $package->package_name }}
                </h3>

                <p style="color:#7655d9; margin-bottom:10px;">
                    <strong>Service:</strong>
                    {{ $package->service->service_name ?? 'Service unavailable' }}
                </p>

                <p style="color:#777; margin-bottom:12px;">
                    {{ $package->description ?? 'No description available.' }}
                </p>

                <p style="margin-bottom:12px;">
                    <strong>Vendor:</strong>
                    {{ $package->vendor->vendorProfile->business_name ?? $package->vendor->name }}
                </p>

                <h3 style="color:#269653; margin-bottom:15px;">
                    Rs. {{ number_format($package->price, 2) }}
                </h3>

                <span style="display:inline-block; background:#e8f8ee; color:#269653; padding:7px 12px; border-radius:5px; font-size:13px;">
                    Available Package
                </span>

            </div>

        @endforeach

    </div>

    <div style="margin-top:25px;">
        {{ $packages->links() }}
    </div>

@else

    <div style="background:#f8f9fc; padding:40px; text-align:center; border-radius:10px;">
        <h3>No Packages Available Yet</h3>
        <p style="color:#777; margin-top:10px;">
            Vendors have not added any active packages yet.
        </p>
    </div>

@endif

@endsection
