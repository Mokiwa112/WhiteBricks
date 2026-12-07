<?php
/**
 * Homepage. Section order follows the approved homepage structure:
 * hero, introduction, services, projects, why choose, process, call to action.
 * (Header and footer come from the shared layout.)
 */

section('hero');
section('intro');
section('services', ['services' => site_services()]);
section('projects', ['portfolio' => $portfolio ?? portfolio_state(site_projects())]);
section('why');
section('process');
section('cta');
