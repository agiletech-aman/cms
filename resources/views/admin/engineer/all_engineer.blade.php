@extends('admin.admin_master')
@section('admin')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">{{ $level ? $level . ' Engineers' : 'All Engineers' }}</h4>
                    <div class="page-title-right">
                        <a href="{{ route('add.engineer', $level ? ['level' => $level] : []) }}" class="btn btn-info">Add {{ $level }} Engineer</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">{{ $level ? $level . ' Engineers' : 'All Engineers' }}</h4><br><br>

                        <table id="example1" class="table table-bordered align-middle" style="border-collapse: collapse; border-spacing: 0; width: 100%; table-layout: fixed;">
                            <thead>
                                <tr>
                                    <th style="width:5%">Sl</th>
                                    <th style="width:22%">Name</th>
                                    <th style="width:13%">Mobile Number</th>
                                    <th style="width:7%">Level</th>
                                    <th style="width:43%">Warehouses</th>
                                    <th style="width:10%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($engineers as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td style="white-space:normal; word-break:break-word">{{ $item->name }}</td>
                                        <td>{{ $item->phone }}</td>
                                        <td>{{ $item->level }}</td>
                                        <td style="white-space:normal; word-break:break-word">{{ $item->warehouses->pluck('username')->implode(', ') ?: 'N/A' }}</td>
                                        <td>
                                            <a href="{{ route('edit.engineer', $item->id) }}" class="btn btn-info sm" title="Edit Data"><i class="fas fa-edit"></i></a>
                                            <a href="{{ route('delete.engineer', $item->id) }}" class="btn btn-danger sm" id="delete" title="Delete Data"><i class="fas fa-trash-alt"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('backend/assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('backend/assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('backend/assets/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('backend/assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script>
    $("#example1").DataTable({
        pageLength: 25,
        aaSorting: [],
        autoWidth: false,
        responsive: false,
        language: {
            paginate: {
                previous: "<i class='mdi mdi-chevron-left'>",
                next: "<i class='mdi mdi-chevron-right'>",
            },
        },
    });
</script>

@endsection
