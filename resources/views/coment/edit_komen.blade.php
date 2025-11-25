@extends('template.master')
@section('content')
<div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Default form</h4>
                    <p class="card-description"> Basic form layout </p>
                    <form class="forms-sample" method="POST" action="{{ route('update_komen',['id' => $one->id]) }}">
                    @csrf
                    @method('PUT') 
                     <input name="coment" type="hidden" class="hidde" value="">
                      <div class="form-group">
                       <label for="post_id">Post ID</label>
                       <input type="number" name="post_id" value="{{ old('post_id', $one->post_id) }}" required>
                        <label for="exampleInputcomment1">koment</label>
                        <input type="text" class="form-control" id="exampleInputcomment1" placeholder="comment" name="comment">
                    <tr>
                <td colspan="2" style="text-align: right;">
                    <input type="submit" value="Simpan Data">
                </td>
            </tr>
        

        





@endsection