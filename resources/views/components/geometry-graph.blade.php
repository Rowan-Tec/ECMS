<div class="geometry-card">

    <div class="geometry-header">
        <strong>FACILIMATH FIELD NOTES</strong>
        <span>NO. 01</span>
    </div>

    <svg
        class="geometry-svg"
        viewBox="0 0 460 220"
        xmlns="http://www.w3.org/2000/svg"
        role="img"
        aria-labelledby="geometryTitle geometryDescription"
    >
        <title id="geometryTitle">Area of a triangle</title>

        <desc id="geometryDescription">
            A triangle with a horizontal base and a dashed
            perpendicular height from the top vertex to the base.
            The area formula is one half times base times height.
        </desc>

        <defs>
            <pattern
                id="geometryGrid"
                width="35"
                height="35"
                patternUnits="userSpaceOnUse"
            >
                <path
                    d="M 35 0 L 0 0 0 35"
                    fill="none"
                    stroke="#45649b"
                    stroke-width="0.8"
                />
            </pattern>
        </defs>

        <!-- Mathematical grid -->
        <rect
            x="0"
            y="0"
            width="460"
            height="220"
            fill="url(#geometryGrid)"
        />

        <!-- Triangle -->
        <path
            d="M 60 175 L 290 35 L 390 175 Z"
            fill="none"
            stroke="#a9c9ff"
            stroke-width="3"
            stroke-linejoin="round"
        />

        <!-- Perpendicular height -->
        <line
            x1="290"
            y1="35"
            x2="290"
            y2="175"
            stroke="#b4d0ff"
            stroke-width="3"
            stroke-dasharray="7 7"
        />

        <!-- Right-angle indicator -->
        <path
            d="M 290 160 L 306 160 L 306 175"
            fill="none"
            stroke="#b4d0ff"
            stroke-width="2.5"
        />

        <!-- Angle indicator -->
        <path
            d="M 103 175 A 43 43 0 0 1 96 153"
            fill="none"
            stroke="#a9c9ff"
            stroke-width="2"
        />

        <!-- Highlighted vertices -->
        <g fill="#c5ffe0">
            <circle cx="60" cy="175" r="6"/>
            <circle cx="290" cy="35" r="6"/>
            <circle cx="390" cy="175" r="6"/>
        </g>
    </svg>

    <div class="geometry-footer">
        <strong>A = ½ × b × h</strong>
        <small>GEOMETRY / AREA</small>
    </div>

</div>