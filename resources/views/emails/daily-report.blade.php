@component('mail::message')
# Daily Report for {{ $reportData['reportDate'] }}

Hello Admin,

Here is your daily summary:

@component('mail::panel')
- **New Users Today:** {{ $reportData['userCount'] }}
- **New Posts Today:** {{ $reportData['postCount'] }}
@endcomponent

@if($reportData['userCount'] > 0)
## New Users:
@component('mail::table')
| Name | Email | Registered At |
|------|-------|--------------|
@foreach($reportData['newUsers'] as $user)
| {{ $user->name }} | {{ $user->email }} | {{ $user->created_at->format('H:i') }} |
@endforeach
@endcomponent
@endif

@if($reportData['postCount'] > 0)
## New Posts:
@component('mail::table')
| Title | Author | Created At |
|-------|--------|------------|
@foreach($reportData['newPosts'] as $post)
| {{ $post->title }} | {{ $post->user->name ?? '-' }} | {{ $post->created_at->format('H:i') }} |
@endforeach
@endcomponent
@endif

Thanks,<br>
{{ config('app.name') }}
@endcomponent
