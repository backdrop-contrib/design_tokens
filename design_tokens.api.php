<?php
/**
 * @file
 * API documentation for Design Tokens hooks.
 */

/**
 * Registers one or more token types with the Design Tokens system.
 *
 * Sub-modules implement this hook to add support for a token type. The parent
 * module calls module_invoke_all('design_tokens_types') when building the admin
 * form and delegates field rendering to the registered callback.
 *
 * Token types that are not registered (because the sub-module is disabled) are
 * silently skipped in the admin UI — their values are not lost, just not shown.
 *
 * @return array
 *   Keyed by type machine name. Each value is an array with keys:
 *   - 'label' (string): Human-readable type name.
 *   - 'field callback' (string): Name of a function that builds the form
 *     element for a single token of this type. The function receives:
 *     - $token_name (string): The token machine name.
 *     - $token (array): The token definition from tokens.inc.
 *     - $current_values (array): Current saved/default values keyed by name.
 *     It must return a Form API element array.
 *
 * @see design_tokens_get_types()
 * @see design_tokens_build_field()
 */
function hook_design_tokens_types() {
  return array(
    'color' => array(
      'label'          => t('Color'),
      'field callback' => 'mymodule_design_tokens_build_color_field',
    ),
  );
}

/**
 * Provides token definitions for a theme that has no tokens.inc file.
 *
 * Lets a module add Design Tokens support to a theme it can't change, such as
 * a core theme. Only called when neither the theme nor any of its base themes
 * has a tokens.inc file. It is called for the theme itself first, then for its
 * base themes; the first module to return tokens is used.
 *
 * The module is also responsible for making the theme's CSS use the tokens.
 *
 * @param string $theme_name
 *   The machine name of the theme.
 *
 * @return array|null
 *   An array with the same keys as $info in tokens.inc, or nothing if the
 *   module doesn't support this theme. Optional extra key:
 *   - 'definition_file': The file the defaults come from, relative to the
 *     theme's folder. Shown on the settings page of subthemes.
 *
 * @see design_tokens_get_provided_info()
 */
function hook_design_tokens_theme_info($theme_name) {
  if ($theme_name === 'basis') {
    return array(
      'groups' => array('colors' => t('Colors')),
      'tokens' => array(
        'basis-link' => array(
          'label' => t('Link color'),
          'type' => 'color',
          'group' => 'colors',
          'default' => '#0073bd',
        ),
      ),
    );
  }
}

/**
 * Alters token definitions after they are loaded from a theme's tokens.inc.
 *
 * @param array $info
 *   The token info array, passed by reference. Keys:
 *   - 'tokens': array of token definitions keyed by token name.
 *   - 'groups': array of group labels keyed by group machine name.
 *   - 'schemes': array of preset scheme definitions.
 *   After the alter hooks run, tokens without a default (or whose default no
 *   hook changed) take their default from the theme's variables file(s). A
 *   default set here wins over the variables file.
 * @param string $theme_name
 *   The machine name of the theme whose tokens are being loaded. When the
 *   active theme (or any theme in its base theme chain) implements this hook
 *   it is called for every theme whose tokens are loaded, so implementations
 *   should check $theme_name. A subtheme's implementation is called with the
 *   subtheme's name, so it can override the 'default' of a token declared by
 *   its base theme.
 *
 * @see design_tokens_load_info()
 */
function hook_design_tokens_info_alter(array &$info, $theme_name) {
  // Example: add a token to a specific theme programmatically.
  if ($theme_name === 'opera') {
    $info['tokens']['color-custom'] = array(
      'label'   => t('Custom Color'),
      'type'    => 'color',
      'default' => '#ff0000',
      'group'   => 'header',
    );
  }
}
