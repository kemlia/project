@extends('template.master')
@section('content')
  <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Data artikel</h4>
                      @if (session('success'))
             <div class="alert alert-success">
                {{ session('success') }}
                    </div>
                    @elseif(session('hapus'))
                    <div class="alert alert-danger">
                {{ session('hapus') }}
                    </div>
                   @elseif(session('berhasil'))
                   <div class="alert alert-success">
                {{ session('berhasil') }}
                    </div>
                    @elseif(session('registrasi'))
                   <div class="alert alert-success">
                {{ session('registrasi') }}
                    </div>
                  @endif
                   
                    <div class ="mb-3">
                   
                    <form class="nav-link mt-2 mt-md-0 d-none d-lg-flex search" action="{{ route('search_data') }}" method="GET">
                  <input type="text" class="form-control" placeholder="Search products" name="cariData">
                  
                </form>
                </div>
                <p class="card-description"> Add class <code>.table-dark</code>
                </p>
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
                         <a href="{{ route('hapus_data', $key->id) }}" type="button" class="btn btn-danger btn-icon-text">Delete
                            <i class="mdi mdi-reload btn-icon-prepend"></i> </a>
                          <a href="{{ route('edit',$key->id) }}"type="button" class="btn btn-dark btn-icon-text"> Edit 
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