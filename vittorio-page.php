<?php
/**
 * Vittorio inner pages (About us, Our services …): the shell around vittorio/pages/<slug>.html.
 *
 * @package DecorPress
 */

vittorio_render( get_queried_object()->post_name );
