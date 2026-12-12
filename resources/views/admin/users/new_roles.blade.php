@extends('layouts.adminlayouts.app')
@push('css')
<style type="text/css">
  label {
    cursor: pointer;
  }
</style>
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
          <span class="pull-right"><a class="btn btn-sm btn-primary" href="{{route('admin.users_roles')}}" >All Roles</a></span>
            <h5>New Roles</h5>
        </div>
      <div class="ibox-content">
         <form action="{{route('admin.users_roles_post')}}" method="post">
            @csrf
        <div class="row">
          <div class="col-md-4">
           
            <div style="border: 1px solid #e3e3f4;padding: 5px;">
            <div class="form-group">
              <label>Roles Name</label>
              <input type="text" name="name" class="form-control" placeholder="Type Roles Name">
            </div>
            <div class="form-group">
              <button type="submit" class="btn btn-success">Submit</button>
            </div>
          </div>
          
          </div>
          <div class="col-md-8">
           <table class="table table-bordered table-hover">
               <tr>
                   <th>Permission</th>
                   <th></th>
                   <th></th>
                   <th></th>
                   <th>
                     <label><input class="checkbox" type="checkbox" name="checkall" id="checkall" style="display: inline-block;"> All 
                            </label>
                   </th>
               </tr>
               <tr>
                   <td>
                     Pages
                   </td>
                   <td>
                     <label> <input name="permission[pages][add]" type="checkbox" > <i></i>Add</label>
                   </td>
                   <td>
                     <label> <input name="permission[pages][edit]" type="checkbox" > <i></i>Edit</label>
                   </td>
                   <td>
                     <label> <input name="permission[pages][delete]" type="checkbox" > <i></i>Delete</label>
                   </td>
                   <td>
                     <label> <input name="permission[pages][list]" type="checkbox" > <i></i>List</label>
                   </td>
               </tr>
               <tr>
                   <td>
                     Service
                   </td>
                   <td>
                     <label> <input name="permission[services][add]" type="checkbox" > <i></i>Add</label>
                   </td>
                   <td>
                     <label> <input name="permission[services][edit]" type="checkbox" > <i></i>Edit</label>
                   </td>
                   <td>
                     <label> <input name="permission[services][delete]" type="checkbox" > <i></i>Delete</label>
                   </td>
                   <td>
                     <label> <input name="permission[services][list]" type="checkbox" > <i></i>List</label>
                   </td>
               </tr>
               <tr>
                   <td>
                     Media
                   </td>
                   <td>
                     
                   </td>
                   <td>
                     
                   </td>
                   <td>
                     
                   </td>
                   <td>
                     <label> <input name="permission[media][list]" type="checkbox" > <i></i>List</label>
                   </td>
               </tr>
               <tr>
                   <td>
                     Categories
                   </td>
                   <td>
                     
                   </td>
                   <td>
                     
                   </td>
                   <td>
                     
                   </td>
                   <td>
                     <label> <input name="permission[categories][list]" type="checkbox" > <i></i>List</label>
                   </td>
               </tr>
               
                <tr>
                   <td>
                     Administrator User
                   </td>
                   <td>
                     
                   </td>
                   <td>
                     
                   </td>
                   <td>
                     
                   </td>
                   <td>
                     <label> <input name="permission[users][list]" type="checkbox" > <i></i>List</label>
                   </td>
               </tr>
               <tr>
                   <td>
                     Menu Setting
                   </td>
                   <td>
                     
                   </td>
                   <td>
                     
                   </td>
                   <td>
                     
                   </td>
                   <td>
                     <label> <input name="permission[menu][list]" type="checkbox" > <i></i>List</label>
                   </td>
               </tr>

               <tr>
                   <td>
                     Setting
                   </td>
                   <td>
                     
                   </td>
                   <td>
                     
                   </td>
                   <td>
                     
                   </td>
                   <td>
                     <label> <input name="permission[setting][list]" type="checkbox" > <i></i>List</label>
                   </td>
               </tr>
               <tr>
                   <td>
                     Slider
                   </td>
                   <td>
                     <label> <input name="permission[sliders][add]" type="checkbox" > <i></i>Add</label>
                   </td>
                   <td>
                     <label> <input name="permission[sliders][edit]" type="checkbox" > <i></i>Edit</label>
                   </td>
                   <td>
                     <label> <input name="permission[sliders][delete]" type="checkbox" > <i></i>delete</label>
                   </td>
                   <td>
                     <label> <input name="permission[sliders][list]" type="checkbox" > <i></i>List</label>
                   </td>
               </tr>

           </table>
          </div>
        </div>
        </form>
        </div>
    </div>
</div>


@endsection
@push('js')
<script type="text/javascript">
  $(document).ready(function(){
    $('#checkall').click(function() {
        var checked = $(this).prop('checked');
        $('input:checkbox').prop('checked', checked);
        $('input:checkbox').toggleClass('checked');
      });

  });
</script>
@endpush