"""
Everything that describes the built-in creatures, in one place.

`SHEET_ROWS` locates each creature's card on the source sheet (art/critters-sprite-sheet.png);
`CREATURES` holds the runtime settings written into builtins.js.
"""

FRAME_COUNT = 14
LAND, SWIM = 'land', 'swim'

# Strip layout shared by every creature.
LAYOUT = {
    'move': [0, 1, 2, 3],
    'idle': [4, 5, 6],
    'sleep': [7, 8, 9],
    'pet': [10, 11],
    'carried': [12, 13],
}

CREATURES = {
    'cat': dict(title='Cat', label='the cat', kind=LAND, cell=96, speed=36, behavior='wander'),
    'dog': dict(title='Dog', label='the dog', kind=LAND, cell=96, speed=44, behavior='wander'),
    'lizard': dict(title='Lizard', label='the lizard', kind=LAND, cell=96, speed=28, behavior='wander'),
    'fish': dict(title='Fish', label='the fish', kind=SWIM, cell=96, speed=30, behavior='swim'),
    'sparky': dict(title='Sparky', label='Sparky', kind=LAND, cell=96, speed=40, behavior='wander'),
    'sparky-clean': dict(title='Clean Sparky', label='Clean Sparky', kind=LAND, cell=96, speed=40, behavior='wander'),
    'atlas': dict(title='Atlas', label='Atlas', kind=LAND, cell=128, speed=32, behavior='wander'),
    'barney': dict(title='Barney', label='Barney', kind=LAND, cell=96, speed=30, behavior='wander'),
}

# Card interiors (rows, in sheet pixels) and grid scale. An entry may also take `erase`:
# per-frame boxes in output-cell pixels, for marks the automatic filter keeps. `scale`
# (grid pixels per sheet pixel, default 0.5) keeps each creature the size it was before the
# sheet was re-rendered with smaller cards; the cell size still caps it.
SHEET_ROWS = {
    'cat': dict(rows=(111, 193), scale=0.53),
    'dog': dict(rows=(203, 284), scale=0.505),
    'lizard': dict(rows=(294, 366), scale=0.505),
    'fish': dict(rows=(377, 445)),
    'sparky-clean': dict(rows=(455, 528), scale=0.52),
    'atlas': dict(rows=(538, 619), scale=0.615),
    'barney': dict(rows=(629, 710), scale=0.535),
    'sparky': dict(rows=(722, 826)),
}

# Every creature is shown at the same pixel scale.
DISPLAY_SCALE = 2 / 3


def animations(name):
    move = 'swim' if CREATURES[name]['kind'] == SWIM else 'walk'
    slow = CREATURES[name]['kind'] == SWIM

    return {
        move: {'frames': LAYOUT['move'], 'fps': 6 if slow else 8},
        'idle': {'frames': [4, 4, 4, 4, 5, 4, 4, 4, 6, 6], 'fps': 4},
        'sleep': {'frames': [7, 8, 9, 8], 'fps': 1 if slow else 2},
        'pet': {'frames': [10, 11, 10, 11], 'fps': 6},
        'carried': {'frames': LAYOUT['carried'], 'fps': 4},
    }
