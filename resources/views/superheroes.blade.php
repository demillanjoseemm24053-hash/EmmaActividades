<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Superheroes</title>  
        
         <style>
        table {
            border-collapse: collapse;
            width: 100%;
            font-family: Arial, sans-serif;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>

    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">
        <h2>Superheroes</h2>
        <table>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Name</th>
                    <th>Real Name</th>
                    <th>Id Universe</th>
                    <th>Gender</th>
                    <th>Created_at</th>
                    <th>Updated_at</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>1</td>
                    <td>Spider-Man</td>
                    <td>Peter Benjamin Parker</td>
                    <td>Male</td>
                    <td>4</td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>Hulk</td>
                    <td>Robert Bruce Banner</td>
                    <td>Male</td>
                    <td>4</td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>Captain America</td>
                    <td>Steven Rogers</td>
                    <td>Male</td>
                    <td>4</td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td>4</td>
                    <td>Superman</td>
                    <td>Clark Kent</td>
                    <td>Male</td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td>5</td>
                    <td>Batman</td>
                    <td>Bruce Wayne</td>
                    <td>Male</td>
                    <td>1</td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td>6</td>
                    <td>Scarlet Spider</td>
                    <td>Ben Reilly</td>
                    <td>Male</td>
                    <td>5</td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td>7</td>
                    <td>Wonder Woman</td>
                    <td>Diana Prince</td>
                    <td>Female</td>
                    <td>1</td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td>8</td>
                    <td>Doomsday</td>
                    <td>Not Applicable</td>
                    <td>Male</td>
                    <td>3</td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td>9</td>
                    <td>Scarlet Witch</td>
                    <td>Wanda Maximoff</td>
                    <td>Female</td>
                    <td>5</td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td>10</td>
                    <td>Nigth Wing</td>
                    <td>Dick Grayson</td>
                    <td>Male</td>
                    <td>3</td>
                    <td></td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </body>
</html>