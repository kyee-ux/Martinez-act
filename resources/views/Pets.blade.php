<div>
  <h1>🐕 Pets</h1>
@foreach($pets as $pet)
  <h3>{{ $pet->name }} ({{ $pet->type }})</h3>
  <p>Age: {{ $pet->age }}</p>
  <p>Shelter: {{ $pet->shelter->name }}</p>
  <p>Status: {{ $pet->adopted ? 'Adopted by ' . optional($pet->adopter)->name : 'Available for Adoption' }}</p>
  <hr>
@endforeach
</div>
