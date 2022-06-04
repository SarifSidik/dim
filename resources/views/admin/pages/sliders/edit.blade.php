@extends('admin.layouts.master')
@section('contents')
{{-- Form --}}
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form action="{{ route('sliders.update',$sliders->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <div class="row">
                        <div class="col-md-4">
                            <div class="fileinput fileinput-new text-center" data-provides="fileinput">
                                <div class="fileinput-new thumbnail img-circle img-raised">
                                    <img src="https://epicattorneymarketing.com/wp-content/uploads/2016/07/Headshot-Placeholder-1.png"
                                        rel="nofollow" alt="...">
                                </div>
                                <div class="fileinput-preview fileinput-exists thumbnail img-circle img-raised"></div>
                                <div>
                                    <span class="btn btn-raised btn-round btn-rose btn-file">
                                        <span class="fileinput-new">Tambah Photo</span>
                                        <span class="fileinput-exists">Change</span>
                                        <input type="file" name="image" required /></span>
                                    <br />
                                    <a href="javascript:;" class="btn btn-danger btn-round fileinput-exists"
                                        data-dismiss="fileinput"><i class="fa fa-times"></i> Remove</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="title">Title</label>
                                <input type="text" class="form-control" name="title" id="title" aria-describedby="title"
                                    placeholder="Enter Title" required>
                                <small id="title" class="form-text text-muted">title for slider</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="Description">Description</label><br>
                                <textarea class="form-control" name="description" id="" rows="3"
                                    placeholder="description for slider" required></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                    </div>

                    <script>
                        // Replace the <textarea id="editor1"> with a CKEditor 4
                                                                                    // instance, using default configuration.
                                                                                    CKEDITOR.replace( 'description' );
                    </script>
                </form>
            </div>
        </div>
    </div>
</div>
{{-- end form --}}
@endsection