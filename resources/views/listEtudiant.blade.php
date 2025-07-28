
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Test avec Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body class="text-center">
    <h1 class="text-center">Crud Etudiant avec Laravel!</h1>
    <hr>
    <a href="/ajouteretudiant" class="btn btn-primary">Ajouter un etudiant</a>
    <hr>
    @if (session('status'))
        <div class="alert alert-success">
            {{session('status')}}
        </div>
        @endif
        <ul>
            @foreach($errors->all() as $error)
            <li class="alert alert-danger">{{$error}}</li>

            @endforeach
        </ul>

    <div class="container text-center">
        <table class="table">
            <thead>
                <tr>
                    <th>prenom</th>
                    <th>name</th>

                    <th>email</th>
                    <th>Classe</th>
                    <th>Action</th>


                </tr>
            </thead>
        <tbody>
            @foreach($etudiant as $etudiant)
            <tr>
                <td>{{$etudiant->prenom}}</td>
                <td>{{$etudiant->nom}}</td>
                <td>{{$etudiant->email}}</td>

                <td>{{$etudiant->classe}}</td>
                <td> <a href="modifieretudiant/{{$etudiant->id}}" class="btn btn-primary">Modifier</a></td>
                <td> <a href="supprimeretudiant/{{$etudiant->id}}" class="btn btn-danger">Supprimer</a></td>
            </tr>
           @endforeach
           
        </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>
