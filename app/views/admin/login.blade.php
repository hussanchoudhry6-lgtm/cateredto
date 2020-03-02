<style>
    body {
        background-image: url(/images/masthead.jpg);
        background-size: cover;
    }

    .wrap {
        width: 400px;
        margin: 0 auto;
        text-align: center;
    }

    img {
        width: 200px;
        margin: 20px 0 60px 0;
    }

    form {
        position: relative;
        top: 10%;
        margin: 0 auto;
        padding: 20px;
        width: 300px;
        border: 2px solid #B9BBBF;
        background: #FFF;
        text-align: left;
    }

    label {
        display: none;
        color: black;
        text-transform: uppercase;
        font-size: 12px;
    }

    input {
        margin-bottom: 10px;

        display: block;
        width: 100%;
        height: 34px;
        padding: 6px 12px;
        font-size: 14px;
        line-height: 1.42857143;
        color: #555;
        background-color: #FFF;
        background-image: none;
        border: 1px solid #CCC;
        border-left: 2px solid #EC6C49;
        border-radius: 0;
        -webkit-appearance: none;
    }

    input:focus {
        box-shadow: none;
        border: 2px solid #EC6C49;
        outline: 0;
    }

    input[type=submit] {
        font-weight: 500;
        font-family: 'Whitney SSm A', 'Whitney SSm B', Helvetica, Arial, sans-serif;
        font-style: normal;
        letter-spacing: 4px;
        word-spacing: 0;
        text-transform: uppercase;
        background-color: #EC6C49;
        color: #FFF;
        border-color: #EC6C49;
        text-align: center;
        margin-bottom: 0;
    }

    .error-msg {
        margin-top: 20px;
    }

    a {
        display: inline-block;
        margin-top: 20px;
        font-size: 12px;
        color: #EC6C49;
        text-decoration: none;
        text-transform: uppercase;
    }

    #footer-credit {
        position: absolute;
        bottom: 20px;
        right: 0;
        left: 0;
        font-family: 'Whitney SSm A', 'Whitney SSm B', Helvetica, Arial, sans-serif;
        font-size: 9px;
        line-height: 1.5;
        text-align: center;
        margin: 0;
        text-align: center;
    }

    #footer-credit a {
        font-weight: bold;
        color: #333;
        margin-top: 0;
        font-size: 9px;
        text-decoration: none;
    }
</style>
<div class="wrap">
    <img src="/images/cateredto_logo.png" alt="catered to logo">
    <form action="login" method="post">
        <div>
            <label for="username">Username</label>
        	<input id="username" type="text" name="username" placeholder="Username" autofocus />
        </div>
        <div>
            <label for="password">Password</label>
            <input id="password" type="password" name="password" placeholder="Password" />
        </div>
        <input id="login" type="submit" name="login" value="login" />
        <div class="error-msg">
            {{{ $message or '' }}}
        </div>
    </form>
    <a href="/">Back to site</a>
</div>

<p id="footer-credit" >&copy; 2020 Catered To Vacation Homes Design &amp; Development by <a href="http://www.designwerk.co.uk" alt="Design and Development by Designwerk" target="_blank">Designwerk</a> Marketing &amp; Consulting by <a href="http://www.momentuminteractive.com/" alt="Marketing and Consulting by Momentum Interactive" target="_blank">Momentum Interactive</a>
</p>


