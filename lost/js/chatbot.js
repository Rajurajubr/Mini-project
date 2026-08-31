async function askBot() {

    const input =
        document.getElementById("question");

    const chat =
        document.getElementById("chat");


    const question =
        input.value.trim();


    if (!question) {

        return;

    }


    chat.innerHTML +=
        "<p><b>You:</b> "
        +
        escapeHTML(question)
        +
        "</p>";


    try {

        const response =
            await fetch(
                "../api/chatbot.php?q="
                +
                encodeURIComponent(
                    question
                )
            );


        const data =
            await response.json();


        chat.innerHTML +=
            "<p><b>Bot:</b> "
            +
            escapeHTML(
                data.answer
            )
            +
            "</p>";


    } catch (error) {

        chat.innerHTML +=
            "<p><b>Bot:</b> Sorry, something went wrong.</p>";

    }


    input.value = "";

    chat.scrollTop =
        chat.scrollHeight;

}


function escapeHTML(text) {

    return text.replace(
        /[&<>"']/g,

        function(character) {

            const map = {

                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#039;"

            };

            return map[character];

        }
    );

}