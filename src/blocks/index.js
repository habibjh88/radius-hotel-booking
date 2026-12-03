/**
 * Block editor entry.
 *
 * Registers the editor UI of blocks whose markup is rendered in PHP
 * (Blocks\BlockManager), so the front end never ships the editor bundle.
 * No blocks yet: the booking search and booking form blocks arrive with M04,
 * each in its own folder imported here.
 */

import './search';

import './booking';

import './rooms';
import './stays';
