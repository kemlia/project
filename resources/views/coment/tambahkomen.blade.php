@extends('template.master')
@section('content')
<div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Default form</h4>
                    <p class="card-description"> Basic form layout </p>
                    @if ($errors->any())
               <div class="alert alert-danger">
                  <ul>
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                     @endforeach
                      </ul>
                       </div>
                     @endif
                    <form class="forms-sample" method="POST" action="{{ route('post_komen') }}">
                    @csrf
                  
                    <div class="form-group">
                      <label for="exampleFormControlSelect3">post_id</label>
                      <select class="form-select form-select-sm" id="exampleFormControlSelect3" name="post_id">
                        @foreach($one as $item)
                            <option  name = "post_id" value="{{ $item->id }}">{{ $item->title }}</option>
                        @endforeach
                      
                     
                        
                        
                      </select>
                    </div>

                    <div class="form-group">
                 <label for="name">Nama</label>
                <input type="text" class="form-control" id="name" placeholder="Nama Anda" name="name">
                   </div>
                      
                      <div class="form-group">
                        <label for="exampleInputcomment1">koment</label>
                        <input type="text" class="form-control" id="exampleInputcomment1" placeholder="comment" name="comment">
                    <tr>
                <td colspan="2" style="text-align: right;">
                    <input type="submit" value="Simpan Data" class="btn btn-danger btn-icon-text">
                </td>
            </tr>
        

        





@endsection