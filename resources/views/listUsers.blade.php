<table>
    <tr>
        <td>ID</td>
        <td>name</td>

        <td>email</td>
    </tr>
    @foreach($user as $us)
    <tr>
        <td>{{us->id}}</td>
        <td>{{us->name}}</td>

        <td>{{us->email}}</td>
    </tr>


</table>