@php
    // Determine Type based on DB columns
    $type = 'image'; 
    $url = asset($material->thumb_image);

    if(!empty($material->pdf)) {
        $type = 'pdf';
        $url = asset($material->pdf);
    } elseif($material->audio_ppt_option == 'yes' && !empty($material->audio_ppt)) {
        $type = 'video'; // Treating Audio/PPT as playable content
        $url = asset($material->audio_ppt);
    }
    
    // Generate a Slug ID for the category tab matching
    $catSlug = \Illuminate\Support\Str::slug($material->category);
@endphp

<div class="material-card">
    <div class="card-img-wrap">
        <img src="{{ asset($material->thumb_image) }}" alt="{{ $material->heading_en }}">
        
        <div class="card-overlay">
            <a href="javascript:void(0)" 
               class="play-btn" 
               data-bs-toggle="modal" 
               data-bs-target="#contentModal"
               data-title="{{ $material->heading_ta }}"
               data-type="{{ $type }}" 
               data-source="{{ $url }}"
               data-category="{{ $material->category }}">
               
               @if($type == 'video') <i class="fas fa-play"></i>
               @elseif($type == 'pdf') <i class="fas fa-file-pdf"></i>
               @else <i class="fas fa-eye"></i> @endif
            </a>
        </div>
    </div>

    <div class="card-body">
        <span class="badge-category">{{ $material->category }}</span>
        <h5 class="material-title text-truncate">{{ $material->heading_ta }}</h5>

        <button class="btn btn-outline-primary btn-view btn-sm"
                data-bs-toggle="modal" 
                data-bs-target="#contentModal"
                data-title="{{ $material->heading_ta }}"
                data-type="{{ $type }}" 
                data-source="{{ $url }}"
                data-category="{{ $material->category }}">
            View Content
        </button>
    </div>
</div>