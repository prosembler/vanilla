<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

use Vanilla\Theme\BoxThemeShim;

if (BoxThemeShim::isActive()) {
    echo $this->fetchView('before-page-box');
}

echo '<div class="Profile">';
BoxThemeShim::startBox();
include($this->fetchViewLocation('user'));
echo Gdn_Theme::module('ProfileFilterModule');
echo $this->fetchView($this->_TabView, $this->_TabController, $this->_TabApplication);
BoxThemeShim::endBox();
echo '</div>';
