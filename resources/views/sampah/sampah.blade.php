@extends('template.master')
@section('content')
  <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                  
                  <br>
                    <h4 class="card-title">Data artikel</h4>
                    @if(session('permanen'))
                    <div class="alert alert-danger" role="alert">
                         {{ session('permanen') }}
                    </div>
                    @endif
                    <div class="table-responsive">
                      <table class="table table-dark">
                        <thead>
                          <tr>
                            <th> no </th>
                            <th> title </th>
                            <th> gambar</th>
                            <th> content </th>
                             <th> aksi</th>
                          </tr>
                           
                        </thead>
                        <tbody>
                        <?php 
                           $i = 1;
                        ?>
                        @foreach($data as $key )
                          
                       
                          <tr>
                            <td>  {{ $i++ }}</td>
                            <td> {{ $key['title'] }}</td>
                           <td>
                           <img src="{{ asset('img/'.$key->gambar) }}" alt="Gambar" width="100">
                           </td>
                            <td> {{ $key['content'] }} </td>
                           

                           <td>
                             <div class="template-demo">
                         <a href="{{ route('hapus_permanent',$key->id) }}" type="button" class="btn btn-danger btn-icon-text">Delete permanent<i class="mdi mdi-reload btn-icon-prepend"></i> </a>
                          <a href="{{ route('restore_data',$key->id) }}"type="button" class="btn btn-dark btn-icon-text"> Restore
                          <i class="mdi mdi-file-check btn-icon-append"></i>
                          </a>

                         
                           </td>
                          </tr>

                          @endforeach
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
              
@endsection