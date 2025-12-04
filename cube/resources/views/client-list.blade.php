<h2>Les clients</h2>
<ul>
   @foreach ($clients as $client)
       <li>{{ $client->nomclient }}</li>
  @endforeach
</ul>