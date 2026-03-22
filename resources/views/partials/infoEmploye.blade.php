<section class="show-info-card">
        <h3>Informations principales de {{ $employe->nom }}</h3>

        <table class="show-info-table">
            <tbody>
                <tr>
                    <th>Nom</th>
                    <td>{{ $employe->nom }}</td>
                </tr>
                <tr>
                    <th>Prenom</th>
                    <td>{{ $employe->prenom }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $employe->email }}</td>
                </tr>
                <tr>
                    <th>NbVoiture</th>
                    <td>{{ $employe->voitures->count() }}</td>
                </tr>
            </tbody>
        </table>
</section>