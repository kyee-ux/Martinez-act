<div>
   🐾 Shelters</h1>
@foreach($Shelters as $shelter)
  <h3>{{ $shelter->name }}</h3>
  <p>Location: {{ $shelter->location }}</p>
  <strong>Pets:</strong>
  <ul>
    @foreach($shelter->pets as $pet)
      <li>{{ $pet->name }} ({{ $pet->type }}) - {{ $pet->adopted ? 'Adopted' : 'Available' }}</li>
    @endforeach
  </ul>
@endforeach
</div>
