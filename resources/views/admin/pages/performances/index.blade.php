@extends('admin.layouts.master')
@section('contents')
<style>
    div.scrollable {
        width: 100%;
        height: 100px;
        margin: 0;
        padding: 0;
        overflow-y: scroll
    }
</style>
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header card-header-rose card-header-icon">
                        <button type="button" rel="tooltip" class="btn btn-danger" data-toggle="modal"
                            data-target="#performances">
                            <span class="material-icons">
                                add_box
                            </span>
                        </button>
                        <h4 class="card-title">Tabel Performances</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Title</th>
                                        <th>List</th>
                                        <th>Image</th>
                                        <th>Description</th>
                                        <th class="text-right">Date</th>
                                        <th class="text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    {{-- $no = 0; --}}
                                    @foreach ($performances as $item)
                                    <tr>
                                        <td class="text-center">{{ $item->id}}</td>
                                        <td class="text-center">{{ $item->title }}</td>
                                        <td class="text-center">{!! $item->list !!}</td>
                                        <td class="text-center"><img src="{{asset("storage/".$item->image)}}"
                                                width="75"></td>
                                        <td class="text-center">
                                            <div class="scrollable">{!! $item->description !!}</div>
                                        </td>
                                        <td class="text-center">{{ $item->created_at }}</td>
                                        <td class="td-actions text-right">
                                            <div class="btn-group dropright">
                                                <button type="button" class="btn btn-secondary dropdown-toggle"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Action
                                                </button>
                                                <div class="dropdown-menu">
                                                    <button class="btn btn-primary btn-sm">
                                                        <a class="dropdown-item"
                                                            href="{{ route('performances.edit',$item->id) }}">
                                                            <i class="material-icons">edit</i>
                                                        </a>
                                                    </button>
                                                    <form action="{{ route('performances.destroy',$item->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-primary btn-sm">
                                                            <a class="dropdown-item">
                                                                <i class="material-icons">close</i>
                                                            </a>
                                                        </button>
                                                    </form>
                                                </div>
                                        </td>
                                        @endforeach
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
@include('admin.pages.performances.create');
{{-- end modal --}}
@endsection