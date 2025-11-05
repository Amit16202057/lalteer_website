<div class="employee-card-wrapper">
  
  <div class="employee-card rounded-3 position-relative">
    
    <div class="employee-card-image position-absolute top-0 start-50 translate-middle">
      <img src="{{ asset('/uploads/member/' . $member->image_path) }}"
           class="img-fluid"
           alt="{{ $member->title }}" />
    </div>

    <div class="employee-card-body">
      <h5 class="text-white text-center"><strong>
        @if(session('lang') == 'en')
          {{ $member->title }}
        @else
          {{ getTranslatedValue('members', 'title', $member->id) }}
        @endif
      </strong>
      </h5>
      
      <h5 class="mb-0 text-white text-center designation-text-fix">
        @if(session('lang') == 'en')
          {{ $member->designation ? $member->designation->title : 'N/A' }}
        @else
          {{ getTranslatedValue('designations', 'title', $member->id) ?? 'N/A' }}
        @endif
      </h5>
      
      <p class="mb-0 text-white text-center p-1">
    @php
        $description = session('lang') == 'en' 
            ? $member->description 
            : getTranslatedValue('members', 'description', $member->id);

        // Allow <br> and <p> only
        $description = strip_tags($description, '<br><p>');
    @endphp

    {!! $description !!}
</p>

    </div>
  </div>
</div>