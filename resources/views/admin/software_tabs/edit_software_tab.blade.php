@extends('layouts.adminlayouts.app')
@section('title')
<title>Edit Software Tab | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
@endpush
@section('contents')

<div class="row">
  <div class="ibox">
    <div class="ibox-title">
      <span class="pull-right"><a href="{{ route('admin.software_tabs') }}" class="btn btn-sm btn-white"><i class="fa fa-arrow-left"></i> All Tabs</a></span>
      <h5>Edit Tab: {{ $tab->title }}</h5>
    </div>
    <div class="ibox-content">
      @include('alerts')
      <div class="row">
        <div class="col-md-8">
          <form action="{{ route('admin.software_tabs_update', $tab->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @include('admin.software_tabs._form', ['tab' => $tab])
            <button type="submit" class="btn btn-success">Update Tab</button>
            <a href="{{ route('admin.software_tabs') }}" class="btn btn-white">Cancel</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
@push('js')
<script>
  $(document).on('input', '.st-icon-input', function () {
    var v = $.trim(this.value) || 'fa-cogs'; if (v.indexOf('fa-') !== 0) v = 'fa-' + v;
    $(this).closest('.input-group').find('.st-icon-preview').attr('class', 'fa ' + v + ' st-icon-preview');
  });
</script>
@endpush
