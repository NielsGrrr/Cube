<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; color: #333; line-height: 1.6; }
        .header { border-left: 5px solid #e30613; padding-left: 15px; margin-bottom: 20px; }
        h1 { font-style: italic; text-transform: uppercase; color: #0d0d0d; margin: 0; }
        .info-block { margin-bottom: 15px; }
        .label { font-weight: bold; color: #555; }
        .message-box { background: #f4f4f4; padding: 20px; border-radius: 4px; margin-top: 20px; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Contact CUBE</h1>
    </div>

    <div class="info-block">
        <div><span class="label">Objet :</span> {{ $data['objet'] }}</div>
        <div><span class="label">De :</span> {{ $data['prenom'] }} {{ $data['nom'] }}</div>
        <div><span class="label">Email :</span> {{ $data['email'] }}</div>
        <div><span class="label">Téléphone :</span> {{ $data['telephone'] }}</div>
    </div>

    <div class="message-box">
        <h3 style="margin-top: 0;">Message :</h3>
        <p style="white-space: pre-wrap;">{{ $data['message'] }}</p>
    </div>
</body>
</html>