@extends('layouts.adminlayouts.app')
@section('title')
<title>Software Leads | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
<style>
  .lead-soft { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: 700; letter-spacing: .5px; color: #fff; }
  .lead-soft.c0 { background: #1c84c6; } .lead-soft.c1 { background: #8b5cf6; } .lead-soft.c2 { background: #f8ac59; }
  .lead-soft.c3 { background: #1ab394; } .lead-soft.c4 { background: #ed5565; } .lead-soft.c5 { background: #23c6c8; }
  .lead-phone { font-size: 15px; font-weight: 600; color: #2f4050; }
  .lead-actions .btn { margin: 2px 2px 2px 0; }
  .lead-muted { color: #999; font-size: 12px; }
</style>
@endpush
@section('contents')

<div class="row">
  <div class="col-lg-3">
    <div class="ibox float-e-margins">
      <div class="ibox-title"><span class="label label-success pull-right">Total</span><h5>ALL LEADS</h5></div>
      <div class="ibox-content"><h1 class="no-margins">{{ $stats['total'] }}</h1><small>Phone numbers collected</small></div>
    </div>
  </div>
  <div class="col-lg-3">
    <div class="ibox float-e-margins">
      <div class="ibox-title"><span class="label label-warning pull-right">Today</span><h5>NEW TODAY</h5></div>
      <div class="ibox-content"><h1 class="no-margins">{{ $stats['today'] }}</h1><small>Leads received today</small></div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="ibox float-e-margins">
      <div class="ibox-title"><span class="label label-info pull-right">By software</span><h5>SOFTWARE</h5></div>
      <div class="ibox-content">
        <div class="row text-center">
          @forelse($bySoftware as $soft => $count)
          <div class="col-xs-4" style="margin-bottom:6px"><h1 class="no-margins">{{ $count }}</h1><span class="lead-soft c{{ crc32($soft) % 6 }}">{{ $soft }}</span></div>
          @empty
          <div class="col-xs-12"><small>No leads yet.</small></div>
          @endforelse
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="ibox">
    <div class="ibox-title">
      <h5>Software Leads <small>&mdash; from the home page software tabs "View Details" popup</small></h5>
    </div>
    <div class="ibox-content">
      @if(Session::has('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
      @endif
      <div class="table-responsive">
        <table class="table table-striped table-bordered table-hover dataTables-example">
          <thead>
            <tr>
              <th width="6%">#</th>
              <th>Name</th>
              <th>Phone</th>
              <th width="13%">Software</th>
              <th width="17%">Date</th>
              <th width="12%">IP</th>
              <th width="20%">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($leads as $lead)
            @php $wa = preg_replace('/^0/', '880', ltrim($lead->phone, '+')); @endphp
            <tr>
              <td>{{ $lead->id }}</td>
              <td>{{ $lead->name ?: '—' }}</td>
              <td><a class="lead-phone" href="tel:{{ $lead->phone }}">{{ $lead->phone }}</a></td>
              <td><span class="lead-soft c{{ crc32($lead->software) % 6 }}">{{ $lead->software }}</span></td>
              <td data-order="{{ $lead->created_at ? $lead->created_at->timestamp : 0 }}">
                {{ $lead->created_at ? $lead->created_at->format('d M Y, h:i A') : '' }}<br>
                <span class="lead-muted">{{ $lead->created_at ? $lead->created_at->diffForHumans() : '' }}</span>
              </td>
              <td><span class="lead-muted">{{ $lead->ip }}</span></td>
              <td class="lead-actions">
                <a href="tel:{{ $lead->phone }}" class="btn btn-xs btn-primary"><i class="fa fa-phone"></i> Call</a>
                <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="btn btn-xs btn-success"><i class="fa fa-whatsapp"></i> WhatsApp</a>
                <button type="button" class="btn btn-xs btn-danger js-lead-del" data-url="{{ route('admin.software_leads_delete', $lead->id) }}" data-phone="{{ $lead->phone }}" title="Delete"><i class="fa fa-trash"></i></button>
              </td>
            </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr>
              <th>#</th><th>Name</th><th>Phone</th><th>Software</th><th>Date</th><th>IP</th><th>Action</th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>

{{-- one shared delete dialog, outside the table so it is never hidden under the backdrop --}}
<div class="modal fade" id="leadDeleteModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="padding: 6px 15px;">
        <a class="modal-title">Confirmation</a>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body" style="padding: 6px 15px;"><p>Delete the lead <strong id="leadDeletePhone"></strong>?</p></div>
      <div class="modal-footer" style="padding: 6px 15px;">
        <button type="button" class="btn btn-default" data-dismiss="modal" style="padding: 2px 15px;">Cancel</button>
        <form id="leadDeleteForm" action="" method="post" style="margin:0">
          @csrf
          <button type="submit" class="btn btn-danger" style="padding: 2px 15px;">Yes, delete</button>
        </form>
      </div>
    </div>
  </div>
</div>

@endsection
@push('js')
<script>
  // delegated, so it also works for rows on other DataTables pages
  $(document).on('click', '.js-lead-del', function () {
    $('#leadDeleteForm').attr('action', $(this).data('url'));
    $('#leadDeletePhone').text($(this).data('phone'));
    $('#leadDeleteModal').appendTo('body').modal('show');
  });
</script>
@endpush
