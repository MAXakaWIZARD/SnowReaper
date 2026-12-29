<!-- BEGIN HEADER -->
# Changelog

All notable changes to this project will be documented in this file.
<!-- END HEADER -->

## [0.14.0](https://github.com/MAXakaWIZARD/SnowReaper/compare/v0.13.0...v0.14.0) (2026-12-29)

### Features

* Replace PHP_CodeSniffer with PhpStan + PHP_CS_Fixer ([105b34](https://github.com/MAXakaWIZARD/SnowReaper/commit/105b3461022fd1b5f879992db0336f70c5c60e28))

### Bug Fixes

* Add guard against save file read error ([a64c24](https://github.com/MAXakaWIZARD/SnowReaper/commit/a64c24679bc340ae291e3d6403013fdc33b362e0))
* Add guard against user profile file read error ([1ddd5e](https://github.com/MAXakaWIZARD/SnowReaper/commit/1ddd5e0fdb23bec5afc9dd45319637f55b7c4153))
* Fix issues found by phpstan ([31f811](https://github.com/MAXakaWIZARD/SnowReaper/commit/31f81180e64ca2f71e222cf82d05db1c605fa4a5))


---

## [0.13.0](https://github.com/MAXakaWIZARD/SnowReaper/compare/v0.12.1...v0.13.0) (2026-12-17)

### Features

* Add coloring for arrows in diff command ([6f8ed0](https://github.com/MAXakaWIZARD/SnowReaper/commit/6f8ed0c806895e95adb31938b45b996afd253edb))
* Add enabled and disabled filters to list installed command ([acb904](https://github.com/MAXakaWIZARD/SnowReaper/commit/acb9046efe21d85c0fc5c51183a0a7e9b79780a8))
* Display mod state (enabled/disabled) in installed list ([50c6a2](https://github.com/MAXakaWIZARD/SnowReaper/commit/50c6a249aa0b7d70fb83b3215741cd53f1276615))
* Improve console helpers ([1f1afa](https://github.com/MAXakaWIZARD/SnowReaper/commit/1f1afa75a62826241328dc1059b1a4fbd3c3d9d9))
* Refactor commands structure ([f33a93](https://github.com/MAXakaWIZARD/SnowReaper/commit/f33a934b670c3b4735cae2d9d97a738e4ba35bb4))


---

## [0.12.1](https://github.com/MAXakaWIZARD/SnowReaper/compare/v0.12.0...v0.12.1) (2026-12-16)

### Bug Fixes

* Fix a bug in multiple mods registering ([a54b03](https://github.com/MAXakaWIZARD/SnowReaper/commit/a54b03a40655c1897e75da91ca1591460a4e2604))


---

## [0.12.0](https://github.com/MAXakaWIZARD/SnowReaper/compare/v0.11.1...v0.12.0) (2026-12-14)

### Features

* Improve mod:info command ([e0a9a1](https://github.com/MAXakaWIZARD/SnowReaper/commit/e0a9a119d380fa882f46730d00b34b66c21a4612))

### Bug Fixes

* Add mod nameId and change importDirName logic ([409ad5](https://github.com/MAXakaWIZARD/SnowReaper/commit/409ad5fb7c01a613ff5b75b8f01c6c40fea8ca2e))
* Fix search mod return value for empty result ([0efbc3](https://github.com/MAXakaWIZARD/SnowReaper/commit/0efbc3e8a66fb57470fb4da1510c35edd2ff7876))


---

## [0.11.1](https://github.com/MAXakaWIZARD/SnowReaper/compare/v0.11.0...v0.11.1) (2026-12-14)

### Bug Fixes

* Add source/target dir display during import ([6260f7](https://github.com/MAXakaWIZARD/SnowReaper/commit/6260f72d3c244f6ccfe27bb04d6064ef62cc9d6d))
* Improve duplicate mods detection during import ([880165](https://github.com/MAXakaWIZARD/SnowReaper/commit/880165ab6e1b126f20444f532f0d8e4b1928b0e2), [3764f2](https://github.com/MAXakaWIZARD/SnowReaper/commit/3764f254a10b65d0bffffd0ebde4ec4ea1fd4cee))


---

## [0.11.0](https://github.com/MAXakaWIZARD/SnowReaper/compare/v0.10.0...v0.11.0) (2026-12-14)

### Features

* Add duplicate mods detection during import ([85a05e](https://github.com/MAXakaWIZARD/SnowReaper/commit/85a05ea8ba408b74fddff92eff08b1af0eed170a))

### Bug Fixes

* Do not create mod dir on import in dry run mode ([d2ad0c](https://github.com/MAXakaWIZARD/SnowReaper/commit/d2ad0c553503d983e2f28d355c48e6d36bdd4024))


---

## [0.10.0](https://github.com/MAXakaWIZARD/SnowReaper/compare/v0.9.0...v0.10.0) (2026-12-14)

### Features

* Add project logo and change console color scheme ([0ac919](https://github.com/MAXakaWIZARD/SnowReaper/commit/0ac919b3f5c1299d9d03872309f2aeb375edac15))
* Implement mods:import command ([877a47](https://github.com/MAXakaWIZARD/SnowReaper/commit/877a47c34b3db81ed96258861edc51c3c2dcda60))

### Bug Fixes

* Add winrar args comments, also add auto-confirm switch (so the process never hangs) and ibck switch (so winrar runs minimized) ([4f379f](https://github.com/MAXakaWIZARD/SnowReaper/commit/4f379fdf7cb97e8d2034c2fc4c7452ec5a6231c9))


---

## [0.9.0](https://github.com/MAXakaWIZARD/SnowReaper/compare/v0.8.0...v0.9.0) (2026-12-14)

### Features

* Add --diffs-only flag to mods:list:diff command ([bf4a15](https://github.com/MAXakaWIZARD/SnowReaper/commit/bf4a15962c07393ebfa28f55bd96bfd2aaeaf884))


---

## [0.8.0](https://github.com/MAXakaWIZARD/SnowReaper/compare/v0.7.0...v0.8.0) (2026-12-14)

### Features

* Add confirmation for already installed mods ([119d94](https://github.com/MAXakaWIZARD/SnowReaper/commit/119d94e93cc4bf9c50511249da17020282296259))
* Add mods:list:diff command ([f5553e](https://github.com/MAXakaWIZARD/SnowReaper/commit/f5553e4ae18b92a53fd92dcc591d03bd6723623d))

### Bug Fixes

* Display short version of the mod in list commands ([e9402c](https://github.com/MAXakaWIZARD/SnowReaper/commit/e9402cb3d11ea704c42d3cc915eedb69a04abc59))


---

## [0.7.0](https://github.com/MAXakaWIZARD/SnowReaper/compare/v0.6.1...v0.7.0) (2026-12-11)

### Features

* Add meta-only flag for mods:install command ([b722f8](https://github.com/MAXakaWIZARD/SnowReaper/commit/b722f8f5e635eefa9e9da60814f40ecba3053e4b))

### Bug Fixes

* Fix mod image references ([fd86ed](https://github.com/MAXakaWIZARD/SnowReaper/commit/fd86ed6b9b947c846cd8ad121287ce9bf5d177f9))


---

## [0.6.1](https://github.com/MAXakaWIZARD/SnowReaper/compare/v0.6.0...v0.6.1) (2026-12-11)

### Bug Fixes

* Uncomment temporary commented download and deletion code ([94f8cc](https://github.com/MAXakaWIZARD/SnowReaper/commit/94f8cc9e2e586cf92ee1ca5362f5f7522d0e33c7))


---

## [0.6.0](https://github.com/MAXakaWIZARD/SnowReaper/compare/v0.5.0...v0.6.0) (2026-12-11)

### Features

* Add ability to enable modio logging via verbosity param ([9b4047](https://github.com/MAXakaWIZARD/SnowReaper/commit/9b4047cd2fbd1865690b36000cf9146bc5910f8d))
* Add more command aliases ([feb788](https://github.com/MAXakaWIZARD/SnowReaper/commit/feb788d0ed53960555968440e82168f7eec3ac00))
* Add prefix to all env vars ([e0a3f1](https://github.com/MAXakaWIZARD/SnowReaper/commit/e0a3f1c0dc6b5b3b5f10bba404f050e4a52cc3c1))
* Implement mods:install and mods:remove commands ([6c5eca](https://github.com/MAXakaWIZARD/SnowReaper/commit/6c5ecad78698906c4ef0a20fc1979c7139ee6717))

### Bug Fixes

* Fix wrong env var references ([5a72cc](https://github.com/MAXakaWIZARD/SnowReaper/commit/5a72cc998e4cc5f55e2d82e49d473f48bbe7f2cc))
* Reuse BASE_PATH for logging ([6bc6a4](https://github.com/MAXakaWIZARD/SnowReaper/commit/6bc6a481ef1a44a241bcd1ab328aa9051ebd0985))


---

## [0.5.0](https://github.com/MAXakaWIZARD/SnowReaper/compare/v0.4.0...v0.5.0) (2026-12-10)

### Features

* Add installed mods command, display mods versions in output ([e2b786](https://github.com/MAXakaWIZARD/SnowReaper/commit/e2b78635246f1ddbcc590911e46b18640dbaa273))
* Add mods info command, improve mods list commands ([79040a](https://github.com/MAXakaWIZARD/SnowReaper/commit/79040ab6519ad4d87bc4311dbe35f964362f5343))
* Fail on empty env vars by default ([5ca024](https://github.com/MAXakaWIZARD/SnowReaper/commit/5ca024d7c5e6ea050dd12145bbd8097aa3e4080a))

### Bug Fixes

* Put modio logging behind the flag ([105972](https://github.com/MAXakaWIZARD/SnowReaper/commit/105972d563c60ab15abf81c9d12f75dbafa99a65))


---

## [0.4.0](https://github.com/MAXakaWIZARD/SnowReaper/compare/v0.3.1...v0.4.0) (2026-12-05)

### Features

* Display additional info during mods deployment ([0cd4f6](https://github.com/MAXakaWIZARD/SnowReaper/commit/0cd4f6a2579d77196cf648437f58c38f960a9910))
* Implement multiple filters in mods deployment ([1d1144](https://github.com/MAXakaWIZARD/SnowReaper/commit/1d1144a9dc7444770f0e343ab47978b276a8c78d))


---

## [0.3.1](https://github.com/MAXakaWIZARD/SnowReaper/compare/v0.3.0...v0.3.1) (2026-12-02)

### Bug Fixes

* Fix save:garage-auto-repair command - also change repair points cost factor ([f8beae](https://github.com/MAXakaWIZARD/SnowReaper/commit/f8beaeb44cd3a3340d2f25251a695df83c50ad80))


---

## [0.3.0](https://github.com/MAXakaWIZARD/SnowReaper/compare/v0.2.2...v0.3.0) (2026-12-02)

### Features

* Add garage auto refueling and repairs control commands ([b854ea](https://github.com/MAXakaWIZARD/SnowReaper/commit/b854eaf787365d8edfe469e59167d99dd50865dd))
* Add gas stations refueling control commands ([050b94](https://github.com/MAXakaWIZARD/SnowReaper/commit/050b942939cd5293e3bed39d9168ec9ebbcef0e4))
* Refactor commands ([3d6b24](https://github.com/MAXakaWIZARD/SnowReaper/commit/3d6b24f1a848e3293c25e9d6548f41a6ebc56c02))


---

## [0.2.2](https://github.com/MAXakaWIZARD/SnowReaper/compare/v0.2.1...v0.2.2) (2026-12-02)

### Bug Fixes

* Fix unnecessary float to int coversions on save, as well as 16 digit float rounding issue to keep diffs extremely clean ([e96e0d](https://github.com/MAXakaWIZARD/SnowReaper/commit/e96e0d1a2ce4b141067ccef535bb987f62684790))


---

## [0.2.1](https://github.com/MAXakaWIZARD/SnowReaper/compare/v0.2.0...v0.2.1) (2026-11-23)

### Bug Fixes

* Add composer lockfile ([f3f737](https://github.com/MAXakaWIZARD/SnowReaper/commit/f3f7373ee24b9bbc7fbf4fc9b6d5c174d5e5693b))


---

## [0.2.0](https://github.com/MAXakaWIZARD/SnowReaper/compare/v0.1.1...v0.2.0) (2026-11-23)

### Features

* Add github release action ([af77b5](https://github.com/MAXakaWIZARD/SnowReaper/commit/af77b582ab74b1d4e6d56fd6d05e047acc9ebfd7))
* Add Windows console script wrapper ([5dafab](https://github.com/MAXakaWIZARD/SnowReaper/commit/5dafabe8fd2e023c6bc6abee0718da50b47966a0))


---

## [0.1.1](https://github.com/MAXakaWIZARD/SnowReaper/compare/v0.1.0...v0.1.1) (2026-07-03)

### Bug Fixes

* Do not hardcode timezone ([425574](https://github.com/MAXakaWIZARD/SnowReaper/commit/4255741d872d44c0d3db6fe94b10d64a0637b0ee))


---

## [0.1.0](https://github.com/MAXakaWIZARD/SnowReaper/compare/d8468c57ec50a180a9d4afdaa0ae2a75b697bb72...v0.1.0) (2026-07-03)

### Features

* Initial version ([d8468c](https://github.com/MAXakaWIZARD/SnowReaper/commit/d8468c57ec50a180a9d4afdaa0ae2a75b697bb72))


---

