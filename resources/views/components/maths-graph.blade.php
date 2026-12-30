<div class="maths-studio-card">
    <div class="maths-studio-header">
        <span class="section-badge">THE MATHS STUDIO</span>
        <span class="maths-figure-label">FIG. 01</span>
    </div>

    <svg
        class="maths-studio-svg"
        viewBox="0 0 400 220"
        xmlns="http://www.w3.org/2000/svg"
        role="img"
        aria-labelledby="mathsGraphTitle mathsGraphDescription"
    >
        <title id="mathsGraphTitle">Graph of y equals x squared minus one</title>
        <desc id="mathsGraphDescription">
            An upward-opening parabola with its vertex at (0, -1)
            and x-intercepts at (-1, 0) and (1, 0).
        </desc>

        <defs>
            <pattern id="mathsSmallGrid" width="20" height="20" patternUnits="userSpaceOnUse">
                <path d="M 20 0 L 0 0 0 20"
                      fill="none"
                      stroke="#34558c"
                      stroke-width="0.7"/>
            </pattern>

            <filter id="mathsCurveGlow" x="-30%" y="-50%" width="160%" height="200%">
                <feGaussianBlur stdDeviation="3"/>
            </filter>
        </defs>

        <!-- Graph background -->
        <rect width="400" height="220" fill="url(#mathsSmallGrid)"/>

        <!-- Coordinate axes -->
        <line x1="0" y1="150" x2="400" y2="150"
              stroke="#6c91cc" stroke-width="1.4"/>

        <line x1="200" y1="0" x2="200" y2="220"
              stroke="#6c91cc" stroke-width="1.4"/>

        <!-- Axis labels -->
        <text x="386" y="142" fill="#9cb6e4" font-size="12">x</text>
        <text x="210" y="14" fill="#9cb6e4" font-size="12">y</text>

        <!--
            Coordinate scale:
            x = 200 + 50 * mathematical_x
            y = 150 - 20 * mathematical_y

            Function: y = x² - 1
            Vertex: (0, -1) -> (200, 170)
            Roots: (-1, 0) -> (150, 150)
                   (1, 0) -> (250, 150)
        -->

        <!-- Soft glow -->
        <path
            d="M 75 45 Q 200 295 325 45"
            fill="none"
            stroke="#89b8ff"
            stroke-width="9"
            opacity="0.35"
            filter="url(#mathsCurveGlow)"
        />

        <!-- Parabola -->
        <path
            d="M 75 45 Q 200 295 325 45"
            fill="none"
            stroke="#a8caff"
            stroke-width="3.5"
            stroke-linecap="round"
        />

        <!-- Highlighted roots and vertex -->
        <g fill="#c5ffe0" stroke="#173669" stroke-width="3">
            <circle cx="150" cy="150" r="5"/>
            <circle cx="200" cy="170" r="5"/>
            <circle cx="250" cy="150" r="5"/>
        </g>
    </svg>

    <div class="maths-studio-footer">
        <strong>y = x² − 1</strong>
        <small>PRACTICE MAKES PROGRESS</small>
    </div>
</div>