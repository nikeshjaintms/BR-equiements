@if(session()->has('success'))
<div class="alert alert-success alert-dismissible fade show d-flex align-items-center justify-content-between p-3 mb-3" role="alert" style="border-radius: 8px; border-left: 4px solid #16a34a;">
    <div>
        <i class="fas fa-check-circle mr-2 text-success"></i> <strong>Success:</strong> {{ session('success') }}
    </div>
    <button type="button" class="close position-relative p-0" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close" style="background: none; border: none; font-size: 1.5rem; line-height: 1; cursor: pointer;">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

@if(session()->has('danger'))
<div class="alert alert-danger alert-dismissible fade show d-flex align-items-center justify-content-between p-3 mb-3" role="alert" style="border-radius: 8px; border-left: 4px solid #dc2626;">
    <div>
        <i class="fas fa-exclamation-circle mr-2 text-danger"></i> <strong>Error:</strong> {{ session('danger') }}
    </div>
    <button type="button" class="close position-relative p-0" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close" style="background: none; border: none; font-size: 1.5rem; line-height: 1; cursor: pointer;">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

@if(session()->has('warning'))
<div class="alert alert-warning alert-dismissible fade show d-flex align-items-center justify-content-between p-3 mb-3" role="alert" style="border-radius: 8px; border-left: 4px solid #f59e0b;">
    <div>
        <i class="fas fa-exclamation-triangle mr-2 text-warning"></i> <strong>Warning:</strong> {{ session('warning') }}
    </div>
    <button type="button" class="close position-relative p-0" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close" style="background: none; border: none; font-size: 1.5rem; line-height: 1; cursor: pointer;">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

@if(isset($errors) && $errors->any())
<div class="alert alert-danger alert-dismissible fade show p-3 mb-3" role="alert" style="border-radius: 8px; border-left: 4px solid #dc2626;">
    <div class="d-flex align-items-center justify-content-between mb-2">
        <div>
            <i class="fas fa-exclamation-triangle mr-2 text-danger"></i> <strong class="text-danger">Validation Error:</strong> Please fix the errors below:
        </div>
        <button type="button" class="close position-relative p-0" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close" style="background: none; border: none; font-size: 1.5rem; line-height: 1; cursor: pointer;">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <ul class="mb-0 pl-4" style="font-size: 13.5px;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif