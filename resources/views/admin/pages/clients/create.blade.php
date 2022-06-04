<!-- Modal -->
<div class="modal fade" id="clients" tabindex="-1" role="dialog" aria-labelledby="clients" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">clients</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

        {{-- Form --}}
        <form action="{{ route('clients.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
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
                    <input type="file" class="form-control" id="image" name="image" required>
                    {{-- <input type="file" name="image[]" multiple="true" /> --}}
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
              <label for="name">Name</label>
              <input type="text" class="form-control" name="name" id="name" aria-describedby="name"
                placeholder="Enter Name" required>
              <small id="name" class="form-text text-muted">name for clients</small>
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <label for="company">Company</label>
              <input type="text" class="form-control" name="company" id="company" aria-describedby="company"
                placeholder="Enter Company" required>
              <small id="company" class="form-text text-muted">company for clients</small>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label for="said">Comments</label><br>
                <textarea class="form-control" name="said" id="said" rows="3" placeholder="description for clients"
                  required></textarea>
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
          </div>

          <script>
            CKEDITOR.replace( 'said' );
          </script>
        </form>
        {{-- end form --}}
      </div>
    </div>
  </div>
</div>
{{-- end modal --}}