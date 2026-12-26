<footer class="main-footer text-sm d-flex flex-column flex-md-row justify-content-between align-items-center p-2">
    <div>
        <strong>
            © {{ date('Y') }}
            <a href="#">TechSys</a>.
        </strong>
        <span class="slogan ms-2">From Hiring to Helpdesk, One Platform.</span>
        All rights reserved.
    </div>

    <div class="float-end d-none d-sm-inline">
        Version 1.0
    </div>
</footer>

<style>
    .slogan {
        color: red;
        font-weight: bold;
        transition: text-shadow 0.3s ease, color 0.3s ease;
        cursor: default;
    }

    .slogan:hover {
        color: black;
        text-shadow: 0 0 5px red, 0 0 10px black, 0 0 15px red;
    }
</style>
