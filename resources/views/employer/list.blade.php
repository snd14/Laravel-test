<!-- @extends("layout.template") -->
<div class="app-wrapper">
	    
	    <div class="app-content pt-3 p-md-3 p-lg-4">
		    <div class="container-xl">
			    
			    <div class="container text-center">
               <hr>
               <a href="/ajouteretudiant" class="btn btn-primary">Ajouter un employer</a>
               <hr>
               <table class="table">
                     <thead>
                        <tr>
                           <th>prenom</th>
                           <th>name</th>
                           <th>email</th>
                           <th>departement</th>
                           <th>Action</th>


                        </tr>
                     </thead>
                  <tbody>
                        @foreach($employer as $etudiant)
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
			    
		    </div><!--//container-fluid-->
	    </div><!--//app-content-->
	    
	    <footer class="app-footer">
		    <div class="container text-center py-3">
		         <!--/* This template is free as long as you keep the footer attribution link. If you'd like to use the template without the attribution link, you can buy the commercial license via our website: themes.3rdwavemedia.com Thank you for your support. :) */-->
            <small class="copyright">Designed with <span class="sr-only">love</span><i class="fas fa-heart" style="color: #fb866a;"></i> by <a class="app-link" href="http://themes.3rdwavemedia.com" target="_blank">Xiaoying Riley</a> for developers</small>
		       
		    </div>
	    </footer><!--//app-footer-->
	    
    </div><!--//app-wrapper-->    


