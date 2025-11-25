  @extends('template.master')
@section('content')
<div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body>
                    <h4 class="card-title">Default form</h4>
                    <p class="card-description"> Basic form layout </p>
                    <form class="forms-sample" method="Post" action="{{ route('update_data', $data->id) }}" enctype="multipart/form-data">
                    @csrf
                      <div class="form-group">
                        <label for="exampleInputtitle1">title</label>
                        <input type="text" class="form-control" id="exampleInputitle1" placeholder="title" name="title" value ="{{ $data->title }}">
                      </div>
                      <div class="form-group">
                        <label for="exampleInputgambar1">gambar</label>
                        <input type="file" class="form-control" id="exampleInputgambar1" placeholder="gambar" name="gambar"  value ="{{ $data->gambar }}">
                      </div>
                      <div class="form-group">
                        <label for="exampleInputcontent1">content</label>
                        <input type="text" class="form-control" id="exampleInputcontent1" placeholder="content" name="content"   value ="{{ $data->content }}">
                      </div>
                    <tr>
                <td colspan="2" style="text-align: right;">
                    <input type="submit" value="Simpan Data">
                </td>
            </tr>
        
  


@endsection