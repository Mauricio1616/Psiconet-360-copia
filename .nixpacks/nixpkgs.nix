{ pkgs ? import <nixpkgs> {} }:

let
  pe = pkgs.phpPackages;
in
pkgs.php.withExtensions (pe: pe.enabled ++ [ "mbstring" "iconv" ])
