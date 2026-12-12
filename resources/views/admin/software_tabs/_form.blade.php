{{-- shared add / edit form for a home page software tab --}}
@php $t = $tab ?? null; @endphp
<div class="form-group">
  <label>Tab Name <span style="color:red">*</span></label>
  @if ($errors->has('title'))<p style="color:red;margin:0;">{{ $errors->first('title') }}</p>@endif
  <input type="text" name="title" class="form-control" maxlength="100" value="{{ old('title', $t->title ?? '') }}" placeholder="e.g. CRM Software" required>
</div>
<div class="row">
  <div class="form-group col-md-6">
    <label>Icon <small>(FontAwesome 4 name)</small></label>
    @if ($errors->has('icon'))<p style="color:red;margin:0;">{{ $errors->first('icon') }}</p>@endif
    <div class="input-group">
      <span class="input-group-addon"><i class="fa {{ $t ? $t->iconClass() : 'fa-cogs' }} st-icon-preview"></i></span>
      <input type="text" name="icon" class="form-control st-icon-input" maxlength="60" value="{{ old('icon', $t->icon ?? 'fa-cogs') }}" placeholder="fa-users">
    </div>
    <small class="text-muted">e.g. fa-cogs, fa-users, fa-shopping-basket, fa-graduation-cap, fa-hospital-o</small>
  </div>
  <div class="form-group col-md-6">
    <label>Order <small>(small number shows first)</small></label>
    @if ($errors->has('sort_order'))<p style="color:red;margin:0;">{{ $errors->first('sort_order') }}</p>@endif
    <input type="number" name="sort_order" class="form-control" min="0" max="9999" value="{{ old('sort_order', $t->sort_order ?? 0) }}">
  </div>
</div>
<div class="form-group">
  <label>Admin Panel Image @if(!$t)<span style="color:red">*</span>@endif <small>(16:9 screenshot works best, e.g. 1600x900, max 4MB)</small></label>
  @if ($errors->has('image'))<p style="color:red;margin:0;">{{ $errors->first('image') }}</p>@endif
  @if($t && $t->image)
    <div style="margin-bottom:8px"><img src="{{ $t->imageUrl() }}" style="max-width:100%;max-height:180px;border:1px solid #e7eaec;border-radius:4px"></div>
  @endif
  <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp" @if(!$t) required @endif>
  @if($t)<small class="text-muted">Leave empty to keep the current image.</small>@endif
</div>
<div class="form-group">
  <label>More Slider Images <small>(optional: with 2+ images the home page shows a slider, main image first)</small></label>
  @if ($errors->has('gallery') || $errors->has('gallery.*'))<p style="color:red;margin:0;">{{ $errors->first('gallery') ?: $errors->first('gallery.*') }}</p>@endif
  @if($t && $t->gallery)
    <div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:8px">
      @foreach($t->gallery as $g)
        <label style="font-weight:normal;text-align:center">
          <img src="{{ asset($g) }}" style="display:block;width:160px;height:80px;object-fit:cover;object-position:top;border:1px solid #e7eaec;border-radius:4px;margin-bottom:4px">
          <input type="checkbox" name="remove_gallery[]" value="{{ $g }}"> Remove
        </label>
      @endforeach
    </div>
  @endif
  <input type="file" name="gallery[]" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp" multiple>
  <small class="text-muted">You can select several images at once. New images are added after the current ones.</small>
</div>
<div class="form-group">
  <label>Address Bar Text <small>(shown above the image)</small></label>
  @if ($errors->has('address_text'))<p style="color:red;margin:0;">{{ $errors->first('address_text') }}</p>@endif
  <input type="text" name="address_text" class="form-control" maxlength="150" value="{{ old('address_text', $t->address_text ?? '') }}" placeholder="admin.natoreit.com / crm / dashboard">
</div>
<div class="form-group">
  <label>Short Description</label>
  @if ($errors->has('description'))<p style="color:red;margin:0;">{{ $errors->first('description') }}</p>@endif
  <textarea name="description" class="form-control" rows="2" maxlength="255" placeholder="Leads, customers, follow-ups and team performance at a glance.">{{ old('description', $t->description ?? '') }}</textarea>
</div>
<div class="row">
  <div class="form-group col-md-5">
    <label>Button Text</label>
    @if ($errors->has('button_text'))<p style="color:red;margin:0;">{{ $errors->first('button_text') }}</p>@endif
    <input type="text" name="button_text" class="form-control" maxlength="50" value="{{ old('button_text', $t->button_text ?? 'View Details') }}">
  </div>
  <div class="form-group col-md-7">
    <label>Button Link</label>
    @if ($errors->has('details_url'))<p style="color:red;margin:0;">{{ $errors->first('details_url') }}</p>@endif
    <input type="text" name="details_url" class="form-control" maxlength="255" value="{{ old('details_url', $t->details_url ?? '') }}" placeholder="/crm-software or https://...">
    <small class="text-muted">Empty = no button.</small>
  </div>
</div>
<div class="row">
  <div class="form-group col-md-6">
    <label>Phone Popup</label>
    <div class="i-checks"><label><input name="ask_phone" type="checkbox" {{ old('ask_phone', $t ? $t->ask_phone : true) ? 'checked' : '' }}> <i></i> Ask phone number before opening the link</label></div>
  </div>
  <div class="form-group col-md-6">
    <label>Status</label>
    <div class="i-checks"><label><input name="status" type="checkbox" {{ old('status', $t ? $t->status : true) ? 'checked' : '' }}> <i></i> Show on home page</label></div>
  </div>
</div>
