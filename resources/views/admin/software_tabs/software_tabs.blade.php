@extends('layouts.adminlayouts.app')
@section('title')
<title>Software Tabs | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
<style>
  .st-thumb { width: 120px; height: 68px; object-fit: cover; object-position: top; border: 1px solid #e7eaec; border-radius: 4px; }
  .st-off { opacity: .55; }
  .st-badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 11px; font-weight: 600; }
  .st-badge.on { background: #e6f7f2; color: #1ab394; } .st-badge.off { background: #fdecee; color: #ed5565; }
  .st-box { border: 1px solid #f0f1f3; padding: 15px; border-radius: 4px; margin-bottom: 20px; }
  .st-box h4 { margin-top: 0; }
</style>
@endpush
@section('contents')

<div class="row">
  <div class="ibox">
    <div class="ibox-title">
      <span class="pull-right"><a href="{{ route('index') }}#nh-services" target="_blank" class="btn btn-sm btn-white"><i class="fa fa-external-link"></i> View on site</a></span>
      <h5>Home Page Software Tabs <small>&mdash; "Our Software Solutions" section</small></h5>
    </div>
    <div class="ibox-content">
      @include('alerts')

      <div class="row">
        <div class="col-md-5">
          <div class="st-box">
            <h4><i class="fa fa-header"></i> Section Heading</h4>
            <form action="{{ route('admin.software_tabs_heading') }}" method="post">
              @csrf
              <div class="form-group">
                <label>Small Title</label>
                <input type="text" name="soft_kicker" class="form-control" maxlength="150" value="{{ old('soft_kicker', $general->soft_kicker) }}">
              </div>
              <div class="form-group">
                <label>Main Title</label>
                <input type="text" name="soft_title" class="form-control" maxlength="200" value="{{ old('soft_title', $general->soft_title) }}">
              </div>
              <div class="form-group">
                <label>Subtitle</label>
                <input type="text" name="soft_subtitle" class="form-control" maxlength="255" value="{{ old('soft_subtitle', $general->soft_subtitle) }}">
              </div>
              <button type="submit" class="btn btn-primary btn-sm">Save Heading</button>
            </form>
          </div>

          <div class="st-box">
            <h4><i class="fa fa-plus-circle"></i> Add New Tab</h4>
            <form action="{{ route('admin.software_tabs_post') }}" method="post" enctype="multipart/form-data">
              @csrf
              @include('admin.software_tabs._form', ['tab' => null])
              <button type="submit" class="btn btn-success">Add Tab</button>
            </form>
          </div>
        </div>

        <div class="col-md-7">
          <div class="table-responsive">
            <table class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th width="8%">Order</th>
                  <th width="25%">Image</th>
                  <th>Tab</th>
                  <th width="22%">Action</th>
                </tr>
              </thead>
              <tbody>
                @forelse($tabs as $tab)
                <tr class="{{ $tab->status ? '' : 'st-off' }}">
                  <td>{{ $tab->sort_order }}</td>
                  <td>@if($tab->image)<img src="{{ $tab->imageUrl() }}" class="st-thumb" alt="">@else <small>No image</small> @endif</td>
                  <td>
                    <strong><i class="fa {{ $tab->iconClass() }}"></i> {{ $tab->title }}</strong><br>
                    <small>{{ $tab->description }}</small><br>
                    <span class="st-badge {{ $tab->status ? 'on' : 'off' }}">{{ $tab->status ? 'Visible' : 'Hidden' }}</span>
                    @if($tab->link())
                      <span class="st-badge" style="background:#eef4ff;color:#1c84c6">{{ $tab->ask_phone ? 'Phone popup' : 'Direct link' }}</span>
                      <br><small class="text-muted">{{ $tab->details_url }}</small>
                    @endif
                  </td>
                  <td>
                    <a href="{{ route('admin.software_tabs_edit', $tab->id) }}" class="btn btn-sm btn-info">Edit</a>
                    <a href="#stDelete{{ $tab->id }}" class="btn btn-sm btn-danger" data-toggle="modal">Delete</a>
                    <div class="modal fade" id="stDelete{{ $tab->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                      <div class="modal-dialog" role="document">
                        <div class="modal-content">
                          <div class="modal-header"><h5 class="modal-title">Confirmation</h5></div>
                          <div class="modal-body">Delete the tab "{{ $tab->title }}"?</div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <form action="{{ route('admin.software_tabs_delete', $tab->id) }}" method="post" style="display:inline">
                              @csrf
                              <button type="submit" class="btn btn-primary">Yes</button>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
                  </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center">No tabs yet. The section is hidden on the home page until you add one.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
@push('js')
<script>
  // live icon preview
  $(document).on('input', '.st-icon-input', function () {
    var v = $.trim(this.value) || 'fa-cogs'; if (v.indexOf('fa-') !== 0) v = 'fa-' + v;
    $(this).closest('.input-group').find('.st-icon-preview').attr('class', 'fa ' + v + ' st-icon-preview');
  });
</script>
@endpush
