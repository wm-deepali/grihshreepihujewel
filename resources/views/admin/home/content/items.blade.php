@include('admin.top-header')
<div class="main-section">
    @include('admin.header')
    @include('admin.home._styles')

    @php $hasImage = array_key_exists('image', $fields); @endphp

    <div class="app-content content container-fluid">
        <div class="detail-page">

            <div class="detail-page-header">
                <div>
                    <h1>{{ $cfg['label'] }}</h1>
                    <div class="crumb">
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a><span>›</span>
                        <a href="{{ route('admin.home-page.index') }}">Manage Home Page</a><span>›</span>
                        {{ $cfg['label'] }}
                    </div>
                </div>
                <a href="{{ route('admin.home.content.items.create', $section) }}" class="btn-primary-dash"><i class="fa fa-plus"></i> Add Item</a>
            </div>

            @if (session('success'))
                <div class="ok-box">{{ session('success') }}</div>
            @endif

            <div class="section-card">
                <table class="data-table">
                    <thead>
                        <tr>
                            @if ($hasImage)<th style="width:120px">Image</th>@endif
                            <th>Item</th>
                            <th style="width:90px">Order</th>
                            <th style="width:110px">Status</th>
                            <th style="width:130px">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $it)
                            <tr>
                                @if ($hasImage)
                                    <td>
                                        <img src="{{ $it->image_url }}" alt=""
                                            style="width:96px;height:54px;object-fit:cover;border-radius:6px;border:1px solid var(--border)">
                                    </td>
                                @endif
                                <td>
                                    <strong>{!! nl2br(e($it->title ?: $it->brand?->name)) !!}</strong>
                                    @php
                                        $sub = $it->brand?->name ?: $it->label;
                                        if ($section === 'price') {
                                            $sub = $it->value ? 'Under ₹' . number_format($it->value) : 'Premium';
                                        }
                                    @endphp
                                    @if ($sub && $sub !== $it->title)
                                        <div style="font-size:12px;color:var(--text-hint);margin-top:2px">{{ $sub }}</div>
                                    @endif
                                </td>
                                <td>{{ $it->sort_order }}</td>
                                <td><span class="pill {{ $it->status ? 'pill-on' : 'pill-off' }}">{{ $it->status ? 'Active' : 'Hidden' }}</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('admin.home.content.items.edit', [$section, $it->id]) }}" class="icon-btn" title="Edit"><i class="fa fa-pencil"></i></a>
                                        <form method="POST" action="{{ route('admin.home.content.items.toggle', [$section, $it->id]) }}">
                                            @csrf
                                            <button type="submit" class="icon-btn" title="{{ $it->status ? 'Hide' : 'Show' }}">
                                                <i class="fa {{ $it->status ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                            </button>
                                        </form>
                                        <button type="button" class="icon-btn danger" title="Delete"
                                            onclick="deleteItem('{{ route('admin.home.content.items.destroy', [$section, $it->id]) }}')"><i class="fa fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="{{ $hasImage ? 5 : 4 }}" style="text-align:center;color:var(--text-hint);padding:32px">Nothing here yet. Click "Add Item".</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@include('admin.footer')

<script>
    function deleteItem(url) {
        Swal.fire({
            title: 'Delete this item?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete'
        }).then(function (r) {
            if (!r.isConfirmed) return;

            $.ajax({
                url: url,
                type: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function () { location.reload(); },
                error: function () { Swal.fire('Error', 'Could not delete. Please try again.', 'error'); }
            });
        });
    }
</script>