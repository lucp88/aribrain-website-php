---
title: Install and launch
summary: Get ARIbrain on your computer and open it, including the one-time security prompt on macOS and Windows.
---

## Install

There are three ways to install ARIbrain. They are described step by step on the [Installation page](index.php?page=install):

| Route | For whom |
|-------|----------|
| **Standalone app** | Most users. Download, unzip, open. No Python needed. |
| **Installer script** | Users who prefer a command-line install. Gives you the `aribrain` command. |
| **From source** | Developers who want to change the code. |

## Launch

**Standalone app:** double-click `ARIbrain.app` (macOS) or `ARIbrain\ARIbrain.exe` (Windows), or run `ARIbrain/ARIbrain` (Linux) from wherever you unpacked the download.

**Installed with the installer script:** open a terminal and run

```bash
aribrain
```

Starting from a terminal is also the best way to troubleshoot, because error messages appear there.

## The first time you open the app

The standalone app is not signed with a paid developer certificate, so the operating system warns you the first time:

- **macOS:** the dialog says the app "cannot be opened" or "is damaged". Close it, open **System Settings → Privacy & Security**, scroll down and click **Open Anyway** next to ARIbrain. On macOS 12 and earlier, right-click the app and choose **Open** instead. You only need to do this once.
- **Windows:** SmartScreen shows "Windows protected your PC". Click **More info**, then **Run anyway**. Needed once.
- **Linux:** there is no prompt. If nothing happens, run `./ARIbrain/ARIbrain` from a terminal to see the error. Missing OpenGL or xcb libraries are the usual cause on minimal installs.

> [!NOTE]
> On macOS the **Open Anyway** button only appears after you have tried to open the app once. Try first, then go to Privacy & Security.

If the app opens but behaves oddly, start it from a terminal to see its output: `ARIbrain.app/Contents/MacOS/ARIbrain` on macOS, or `ARIbrain\ARIbrain.exe` from a Command Prompt on Windows.

## The start screen

When ARIbrain opens you see two buttons:

![The ARIbrain start screen with New Project and Load Project](../../../images/app/start-landing.webp "The start screen.")

| Button | What it does |
|--------|--------------|
| **New Project** | Start a new analysis from a statistical map. See [Start a new project](new-project.md). |
| **Load Project** | Open a saved `.ari` project and continue where you left off. See [Save and load projects](save-and-load.md). |
