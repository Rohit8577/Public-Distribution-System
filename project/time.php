<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voting Toggle</title>
    <style>
        #toggleButton {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        #toggleButton.stop {
            background-color: #dc3545;
        }
    </style>
</head>
<body>
    <h1>Voting System</h1>
    <button id="toggleButton">Start Voting</button>

    <script>
        const toggleButton = document.getElementById('toggleButton');
        let isVotingActive = false;

        toggleButton.addEventListener('click', () => {
            isVotingActive = !isVotingActive;

            if (isVotingActive) {
                toggleButton.textContent = 'Stop Voting';
                toggleButton.classList.add('stop');
                console.log('Voting started.');
                // Add logic to enable voting submissions
            } else {
                toggleButton.textContent = 'Start Voting';
                toggleButton.classList.remove('stop');
                console.log('Voting stopped.');
                // Add logic to disable voting submissions
            }
        });
    </script>
</body>
</html>
