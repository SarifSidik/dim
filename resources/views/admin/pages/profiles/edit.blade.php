@extends('admin.layouts.master')
@section('contents')
{{-- Form --}}
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form action="{{ route('profiles.update',$profiles->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="fileinput fileinput-new text-center" data-provides="fileinput">
                                <div class="fileinput-new thumbnail img-circle img-raised">
                                    <img src="https://epicattorneymarketing.com/wp-content/uploads/2016/07/Headshot-Placeholder-1.png"
                                        rel="nofollow" alt="...">
                                </div>
                                <div class="fileinput-preview fileinput-exists thumbnail img-circle img-raised"></div>
                                <div>
                                    <span class="btn btn-raised btn-round btn-rose btn-file">
                                        <span class="fileinput-new">Tambah Photo Strukture</span>
                                        <span class="fileinput-exists">Change</span>
                                        <input type="file" class="form-control" id="strukture" name="strukture"
                                            required>
                                    </span>
                                    <br />
                                    <a href="javascript:;" class="btn btn-danger btn-round fileinput-exists"
                                        data-dismiss="fileinput"><i class="fa fa-times"></i> Remove</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="fileinput fileinput-new text-center" data-provides="fileinput">
                                <div class="fileinput-new thumbnail img-circle img-raised">
                                    <img src="https://epicattorneymarketing.com/wp-content/uploads/2016/07/Headshot-Placeholder-1.png"
                                        rel="nofollow" alt="...">
                                </div>
                                <div class="fileinput-preview fileinput-exists thumbnail img-circle img-raised"></div>
                                <div>
                                    <span class="btn btn-raised btn-round btn-rose btn-file">
                                        <span class="fileinput-new">Tambah Photo Legality</span>
                                        <span class="fileinput-exists">Change</span>
                                        <input type="file" class="form-control" id="legality" name="legality" required>
                                    </span>
                                    <br />
                                    <a href="javascript:;" class="btn btn-danger btn-round fileinput-exists"
                                        data-dismiss="fileinput"><i class="fa fa-times"></i> Remove</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="visi">Visi</label><br>
                            <textarea class="form-control" name="visi" id="visi" rows="3" placeholder="enter visi"
                                required></textarea>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="misi">Misi</label>
                            <textarea class="form-control" name="misi" id="misi" rows="3"
                                placeholder="use commas to separate" required></textarea>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="moto">Moto</label>
                            <input type="text" class="form-control" name="moto" id="moto" aria-describedby="moto"
                                placeholder="Enter moto" required>
                            <small id="moto" class="form-text text-muted">moto for profiles</small>
                        </div>
                    </div>


                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="Description">Description</label>
                            <textarea class="form-control" name="description" id="description" rows="3"
                                placeholder="description for profiles" required></textarea>
                        </div>
                    </div>


                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                    </div>

                    <script>
                        CKEDITOR.replace( 'description' );
                                    CKEDITOR.replace( 'visi' );
                    </script>
                </form>
            </div>
        </div>
    </div>
</div>
{{-- end form --}}
@endsection