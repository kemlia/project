@extends('template.master')
@section( 'content')
 <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Data comment</h4>

                    <div class="mb-3">
  <a href="{{ route('tambah_coment') }}" class="btn btn-danger btn-icon-text">
    Tambah Komentar
    <i class="mdi mdi-add btn-icon-append"></i>
  </a>
</div>

    
                @csrf            
                    <div class ="mb-3">
                </form>
                </div>
                <p class="card-description"> Add class
                </p>
                    <div class="table-responsive">
                      <table class="table table-dark">
                        <thead>
                          <tr>
                            <th> no </th>
                            <th> post_id </th>
                            <th> comment</th>
                            <th>aksi</th>
                           
                          </tr>
                           
                        </thead>
                        <tbody>
                        <?php 
                           $i = 1;
                        ?>
                        @foreach($one as $lucas)
                          
                       
                          <tr>
                           <td>{{ $i++ }}</td>
                          <td>{{ $lucas->post->title ?? 'data tidak ditemukan' }}</td>

                             
                            <td>{{ $lucas ['comment'] }}</td>


                            
                           <td>
                             <div class="template-demo">
                         <a href="{{ route('hapus_coment', $lucas->id) }}" type="button" class="btn btn-danger btn-icon-text">Delete
                            <i class="mdi mdi-reload btn-icon-prepend"></i> </a>
                          <a href="{{ route('edit_komen',$lucas->id) }}"type="button" class="btn btn-dark btn-icon-text"> Edit 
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