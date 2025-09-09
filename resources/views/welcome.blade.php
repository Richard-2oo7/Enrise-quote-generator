<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Random quotes</title>
</head>
<body>
    <h1>Quotes</h1>
    <ul id="quotes-list">
        @foreach ($quotes as $quote)
            <li>{{ $quote['value'] }}</li>
        @endforeach
    </ul>
    <button onclick="fetchNewQuotes()">Refresh Quotes</button>
</body>
<script>
    async function fetchNewQuotes() {
        let quotes;

        try {
            let response = await fetch('/getquotes');

            if (response.ok) {
                quotes = await response.json();
                console.log(quotes);
            }

        } catch (error) {
            console.error(error);
        }

        // Reload the quotes list
        if (quotes) {
            const quoteslist = document.querySelector('#quotes-list');
            quoteslist.innerHTML = '';

            for (let quote of quotes) {
                let listItem = document.createElement('li');
                listItem.innerHTML = quote['value'];
                quoteslist.appendChild(listItem);
            }
        }
    }
</script>
</html>
