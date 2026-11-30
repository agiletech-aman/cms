@csrf
<div class="row mb-3">
    <label for="name" class="col-sm-2 col-form-label">Name <code>*</code></label>
    <div class="col-sm-10">
        <input class="form-control @error('name') is-invalid @enderror" required type="text" placeholder="Engineer Name"
            name="name" id="name" value="{{ old('name', $engineer->name ?? '') }}">
        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
    </div>
</div>
<div class="row mb-3">
    <label for="email" class="col-sm-2 col-form-label">Email <code>*</code></label>
    <div class="col-sm-10">
        <input class="form-control @error('email') is-invalid @enderror" required type="email" placeholder="Email"
            name="email" id="email" value="{{ old('email', $engineer->email ?? '') }}">
        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
    </div>
</div>
<div class="row mb-3">
    <label for="phone" class="col-sm-2 col-form-label">Mobile Number <code>*</code></label>
    <div class="col-sm-10">
        <input class="form-control @error('phone') is-invalid @enderror" required type="text" placeholder="10 digit mobile number"
            name="phone" id="phone" maxlength="10" pattern="[6-9][0-9]{9}" inputmode="numeric"
            value="{{ old('phone', $engineer->phone ?? '') }}">
        @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
    </div>
</div>
<div class="row mb-3">
    <label for="level" class="col-sm-2 col-form-label">Engineer Level <code>*</code></label>
    <div class="col-sm-10">
        @php $selectedLevel = old('level', $engineer->level ?? ($level ?? '')); @endphp
        <select class="form-select @error('level') is-invalid @enderror" required name="level" id="level">
            <option value="">Select Level</option>
            @foreach(\App\Models\Engineer::LEVELS as $lvl)
                <option value="{{ $lvl }}" {{ $selectedLevel === $lvl ? 'selected' : '' }}>{{ $lvl }} Engineer</option>
            @endforeach
        </select>
        @error('level') <span class="text-danger">{{ $message }}</span> @enderror
    </div>
</div>
<div class="row mb-3">
    <label for="warehouse_ids" class="col-sm-2 col-form-label">Warehouses <code>*</code></label>
    <div class="col-sm-10">
        @php $selectedWarehouses = array_map('intval', old('warehouse_ids', isset($engineer) ? $engineer->warehouses->pluck('id')->all() : [])); @endphp
        <select class="select2 form-control @error('warehouse_ids') is-invalid @enderror" multiple="multiple" required
            name="warehouse_ids[]" id="warehouse_ids" data-placeholder="Select Warehouse(s)">
            @foreach($warehouses as $wh)
                <option value="{{ $wh->id }}" {{ in_array($wh->id, $selectedWarehouses, true) ? 'selected' : '' }}>{{ $wh->username }}</option>
            @endforeach
        </select>
        @error('warehouse_ids') <span class="text-danger">{{ $message }}</span> @enderror
    </div>
</div>
<link href="{{ asset('backend/assets/libs/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="{{ asset('backend/assets/libs/select2/js/select2.min.js') }}"></script>
<script>$(function () { $('#warehouse_ids').select2(); });</script>
