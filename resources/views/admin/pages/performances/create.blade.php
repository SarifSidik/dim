<!-- Modal -->
<div class="modal fade" id="performances" tabindex="-1" role="dialog" aria-labelledby="performances" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Performances</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

        {{-- Form --}}
        <form action="{{ route('performances.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="row">
            <div class="col-md-4 offset-4">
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
                    <input type="file" class="form-control" id="image" name="image" required>
                  </span>
                  <br />
                  <a href="javascript:;" class="btn btn-danger btn-round fileinput-exists" data-dismiss="fileinput"><i
                      class="fa fa-times"></i> Remove</a>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <label for="title">Title</label>
              <input type="text" class="form-control" name="title" id="title" aria-describedby="title"
                placeholder="Enter title" required>
              <small id="title" class="form-text text-muted">title for performances</small>
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <label for="list">List</label><br>
              <textarea class="form-control" name="list" id="list" rows="3" placeholder="list for performances"
                required></textarea>
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <label for="Description">Description</label><br>
              <textarea class="form-control" name="description" id="description" rows="3"
                placeholder="descripion for performances" required></textarea>
            </div>
          </div>


          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
          </div>

          <script>
            CKEDITOR.replace( 'description' );
            CKEDITOR.replace( 'list' );
          </script>
        </form>
        {{-- end form --}}
      </div>
    </div>
  </div>
</div>
{{-- end modal --}}