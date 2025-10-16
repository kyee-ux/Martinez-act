<div>
   <h1>💖 Adopters</h1>
@foreach($adopters as $adopter)
  <p><strong>{{ $adopter->name }}</strong> adopted <em>{{ $adopter->pet->name }}</em> ({{ $adopter->pet->type }})</p>
  <p>Contact: {{ $adopter->contact }}</p>
  <hr>
@endforeach
</div>
