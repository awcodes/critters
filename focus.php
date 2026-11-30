<?php

declare(strict_types=1);

use Awcodes\Focus\Card;
use Awcodes\Focus\Enums\Size;
use Awcodes\Focus\Screenshot;
use Awcodes\Focus\ScreenshotSuite;
use Playwright\Page\PageInterface;

/*
 * Documentation screenshots for Critters, generated with awcodes/focus from the Workbench (run `composer build`
 * first). Most use the `demo` panel, a fixed dashboard made for screenshots; the aquarium shows ambient mode. Focus asks for reduced motion, so creatures stand still, and it freezes the clock that seeds the
 * runtime's random placement. pose() still places each creature explicitly, so a screenshot shows the same
 * creature, ledge and frame on every run.
 */

/**
 * Places the page's creature and shows one still frame of `action`. In a panel, `surface` is a ledge id and
 * `offset` is measured from its left edge; in an ambient panel, `surface` is `region` and `offset`/`offsetY` are
 * measured from the region's top-left corner. Optionally switches creature first (the choice lives in this
 * capture's fresh browser context only). Uses the runtime's internals, which is fine for Workbench-only tooling.
 */
$pose = fn (string $surface, int $offset, string $action = 'idle', int $direction = 1, ?string $creature = null, int $offsetY = 0): Closure => function (PageInterface $page) use ($surface, $offset, $action, $direction, $creature, $offsetY): void {
    $page->evaluate(<<<'JS'
        ({ surface, offset, offsetY, action, direction, creature }) => {
            const api = window.Critters
            if (creature) api.setCreature(creature)

            const { creature: instance, environment } = api.runtime
            const placement = { surfaceId: surface, offset, offsetY, hop: null }
            environment.invalidate({ rediscover: true })
            environment.ensureMeasured(instance.size)
            instance.placement = surface === 'region'
                ? environment.anchor(placement, instance.size)
                : environment.anchor(placement, environment.ledge(surface), instance.size)
            instance.intent = { action, direction }
            instance.still(action)
            // Under reduced motion the runtime redraws the default still (sleep) when the page settles;
            // pausing keeps this pose.
            api.runtime.pause('focus')
        }
        JS, compact('surface', 'offset', 'offsetY', 'action', 'direction', 'creature'));
};

// The awcodes card templates frame each screenshot at 1400x816. A 64px creature is lost at that size, so the card
// source is captured in the same shape at 3/4 size (above Filament's 1024px sidebar breakpoint) and the template
// scales it up; at scale 2 it is still sharper than the slot.
$cardSlot = [1050, 612];

return ScreenshotSuite::make()
    ->screenshots([
        // A whole panel with the cat resting on a section.
        Screenshot::make('panel')
            ->viewportSize(1200, 800)
            ->visit('/demo')
            ->waitFor('[data-critters-creature]')
            ->ready($pose('section:Orders', 230))
            ->viewport(),

        Screenshot::make('picker')
            ->visit('/demo')
            ->waitFor('[data-critters-creature]')
            ->ready(fn (PageInterface $page) => $page->evaluate('() => window.Critters.choose()'))
            ->waitFor('.critters-picker')
            ->focus('.critters-picker'),

        Screenshot::make('user-menu')
            ->visit('/demo')
            ->waitFor('[data-critters-creature]')
            ->click('.fi-user-menu-trigger')
            ->waitFor('.fi-dropdown-panel:visible')
            ->focus('.fi-dropdown-panel:visible'),

        Screenshot::make('ambient')
            ->viewportSize(1200, 800)
            ->visit('/aquarium')
            ->waitFor('[data-critters-creature]')
            ->ready($pose('region', 300, 'swim', 1, offsetY: 110))
            ->focus('[data-critters-region="tank"]'),

        // The share-image source, shaped to the card templates' screenshot slots: Sparky resting on a stat card. The two-up templates show it dark in slot 1 and light in slot 2, so it is captured in both
        // themes.
        Screenshot::make('card-panel')
            ->viewportSize(...$cardSlot)
            ->visit('/demo')
            ->waitFor('[data-critters-creature]')
            ->ready($pose('section:Customers', 150, creature: 'sparky'))
            ->viewport(),
    ])
    ->cardTemplates('https://github.com/awcodes/focus-templates/tree/v2.1.0/dist')
    ->cards([
        // Open Graph and the GitHub social preview share one 2400x1260 template; GitHub crops 30px top and bottom.
        Card::make('social')
            ->template('two-up-wide')
            ->title('Critters')
            ->screenshots(['card-panel', 'card-panel'])
            ->sizes([Size::OpenGraph, Size::GitHubSocial]),

        // The Filament plugin directory's 2560x1440 thumbnail.
        Card::make('thumbnail')
            ->template('two-up')
            ->title('Critters')
            ->screenshots(['card-panel', 'card-panel'])
            ->sizes([Size::Filament]),

        // Unbranded 16:9 image for aw.codes, which adds its own heading: the same screenshots, no text or logo.
        Card::make('plain')
            ->template('two-up-plain')
            ->screenshots(['card-panel', 'card-panel'])
            ->sizes([[2560, 1440]])
            ->scale(1),
    ]);
