<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Test avec Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body>
        <h1 class="text-center">Modidifer Etudiant avec Laravel!</h1>
        <hr>
    
    
    <div class="container">
        <form action="/etudiant/modifier"  methode="post">
            @csrf
            <div>
            <input  class="form-control" type="hidden" name="idEtudiant" id="id" value="{{$etudiant->id}}">

            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" class="form-control" name="nom" id="nom" value="{{$etudiant->nom}}">

            </div>
            <div class="form-group">
                <label for="nom">Prenom</label>
                <input type="text" class="form-control" name="prenom" id="prenom" value="{{$etudiant->prenom}}">

            </div>
            <div class="form-group">
                <label for="nom">Email</label>
                <input type="text" class="form-control" name="email" id="email" value="{{$etudiant->email}}">

            </div>
            <div class="form-group">
                <label for="nom">Classe</label>
                <input type="text" class="form-control" name="classe" id="classe" value="{{$etudiant->classe}}">

            </div>
            </div>
            <br>
            <button type="submit" class="btn btn-info"> Modifier</button>
            <a href="/listEtudiant"  class="btn btn-primary"> Revenir</a>

        </form>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</div>