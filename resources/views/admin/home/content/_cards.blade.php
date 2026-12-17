{{-- Widget cards for every dynamic home section. Include inside .widget-grid of admin/home/index --}}
@foreach (\App\Http\Controllers\Admin\HomeContentController::sections() as $key => $cfg)
    <div class="widget-card">
        <div class="widget-head">
            <div class="widget-icon wi-accent"><i class="fa {{ $cfg['icon'] }}"></i></div>
            <div>
                <span class="widget-title">{{ $cfg['label'] }}</span><br>
                <span class="type-badge {{ $cfg['items'] ? 'tb-multiple' : 'tb-fixed' }}">
                    <i class="fa {{ $cfg['items'] ? 'fa-clone' : 'fa-file-o' }}"></i> {{ $cfg['items'] ? 'Heading + items' : 'Single' }}
                </span>
            </div>
        </div>
        <div class="widget-actions">
            <a href="{{ route('admin.home.content.section.edit', $key) }}" class="btn-manage"><i class="fa fa-pencil"></i> {{ $cfg['items'] ? 'Heading' : 'Manage' }}</a>
            @if ($cfg['items'])
                <a href="{{ route('admin.home.content.items.index', $key) }}" class="btn-secondary-sm"><i class="fa fa-list"></i> Items</a>
            @endif
        </div>
    </div>
@endforeach